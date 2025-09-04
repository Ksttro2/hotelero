<?php
// Imprimir ticket en impresora térmica ESC/POS (XP-80C)

if (!isset($_GET['id'])) {
    http_response_code(400);
    echo "Falta parámetro id";
    return;
}

$id = intval($_GET['id']);

// Carga operación
$operacion = ProcesoData::getById($id);
if (!$operacion) {
    http_response_code(404);
    echo "Operación no encontrada";
    return;
}

// Config empresa
$conf = ConfiguracionData::getAllConfiguracion();
$empresaNombre = $conf && $conf->nombre != 'NULL' ? $conf->nombre : '';
$empresaDireccion = $conf && $conf->direccion != 'NULL' ? $conf->direccion : '';
$empresaTelefono = $conf && $conf->telefono != 'NULL' ? $conf->telefono : '';
$empresaRnc = $conf && $conf->rnc != 'NULL' ? $conf->rnc : '';

// Config impresora
require_once dirname(__DIR__, 2) . '/config/printer.php';

// Utilidades de formato ESC/POS
function esc_init() { return "\x1B@"; }
function esc_align($mode) { return "\x1Ba" . chr($mode); }
function esc_emphasized($on) { return "\x1B" . ($on ? "E\x01" : "E\x00"); }
function esc_double_height($on) { return "\x1B" . ($on ? "!\x10" : "!\x00"); }
function esc_cut_partial() { return "\x1D\x56\x01"; }
function esc_pulse_drawer() { return "\x1B\x70\x00\x19\xFA"; }
function esc_feed($n = 3) { return str_repeat("\n", max(0, intval($n))); }

function wrap_text($text, $width) {
    $lines = [];
    foreach (preg_split("/(\r?\n)/", $text) as $p) {
        $p = trim($p);
        if ($p === '') { $lines[] = ''; continue; }
        $lines = array_merge($lines, explode("\n", wordwrap($p, $width, "\n", true)));
    }
    return $lines;
}

function line_item($qty, $name, $price, $width) {
    $qty = (string)$qty;
    $price = number_format($price, 2, '.', '');
    $leftCol = $qty . ' ';
    $rightCol = $price;
    $spaceForName = max(0, $width - strlen($leftCol) - strlen($rightCol) - 1);
    $nameWrapped = wrap_text($name, $spaceForName);
    $out = '';
    foreach ($nameWrapped as $i => $line) {
        if ($i === 0) {
            $out .= $leftCol . str_pad($line, $spaceForName) . ' ' . $rightCol . "\n";
        } else {
            $out .= str_repeat(' ', strlen($leftCol)) . str_pad($line, $spaceForName) . "\n";
        }
    }
    return $out;
}

function send_buffer($buffer, &$error = '') {
    global $PRINTER_IP, $PRINTER_IP_PORT, $PRINTER_TARGET, $PRINTER_SHARE_NAME;
    $attempted = false;
    if (!empty($PRINTER_IP)) {
        $attempted = true;
        $errno = 0; $errstr = '';
        $sock = @fsockopen($PRINTER_IP, isset($PRINTER_IP_PORT)?intval($PRINTER_IP_PORT):9100, $errno, $errstr, 2.0);
        if ($sock) {
            $w = @fwrite($sock, $buffer);
            @fclose($sock);
            if ($w !== false) { return true; }
            $error = 'Socket write failed';
        } else {
            $error = 'Socket open failed: ' . $errno . ' ' . $errstr;
        }
    }
    // Resolver destino si se indicó solo nombre compartido
    $target = $PRINTER_TARGET;
    if (empty($target) && !empty($PRINTER_SHARE_NAME)) {
        $target = "\\\\localhost\\" . $PRINTER_SHARE_NAME;
    }
    if (!empty($target)) {
        $attempted = true;
        set_error_handler(function($errno, $errstr){});
        $fp = @fopen($target, 'wb');
        if ($fp) {
            $ok = (@fwrite($fp, $buffer) !== false);
            @fclose($fp);
            restore_error_handler();
            if ($ok) return true;
            $error = 'fopen/fwrite failed';
        } else {
            restore_error_handler();
        }
        $tmp = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'ticket_' . time() . '.bin';
        if (@file_put_contents($tmp, $buffer) !== false) {
            $cmd = 'cmd /C copy /B "' . str_replace('/', '\\', $tmp) . '" "' . $target . '"';
            $des = [1=>['pipe','w'], 2=>['pipe','w']];
            $p = @proc_open($cmd, $des, $pipes);
            if (is_resource($p)) {
                $out = stream_get_contents($pipes[1]); $err = stream_get_contents($pipes[2]);
                foreach($pipes as $pi){ if (is_resource($pi)) fclose($pi); }
                $exit = proc_close($p);
                if ($exit === 0) { @unlink($tmp); return true; }
                $error = 'cmd copy exit=' . $exit . ' out=' . trim($out) . ' err=' . trim($err);
            } else {
                $error = 'proc_open failed for cmd copy';
            }
        } else {
            $error = 'No se pudo crear archivo temporal';
        }
    }
    if (!$attempted) {
        $error = 'Configuración inválida: defina PRINTER_IP o PRINTER_TARGET.';
    }
    return false;
}

// Construir contenido del ticket
$W = isset($PRINTER_CHARS_PER_LINE) ? intval($PRINTER_CHARS_PER_LINE) : 32;
$buffer = '';
$buffer .= esc_init();
$buffer .= esc_align(1);
$buffer .= esc_emphasized(true) . esc_double_height(true);
$buffer .= ($empresaNombre ? $empresaNombre : 'TICKET') . "\n";
$buffer .= esc_emphasized(false) . esc_double_height(false);
if ($empresaRnc) { $buffer .= "RUC: " . $empresaRnc . "\n"; }
if ($empresaDireccion) { foreach (wrap_text($empresaDireccion, $W) as $ln) { $buffer .= $ln . "\n"; } }
if ($empresaTelefono) { $buffer .= "Tel: " . $empresaTelefono . "\n"; }
$buffer .= str_repeat('-', min(32, $W)) . "\n";

// Datos cabecera
$buffer .= esc_align(0);
$buffer .= "Ticket #: #" . str_pad($operacion->id, 5, '0', STR_PAD_LEFT) . "\n";
$buffer .= "Fecha: " . $operacion->fecha_salida . "\n";
if ($operacion->getCliente()) {
    $buffer .= "Cliente: " . $operacion->getCliente()->nombre . "\n";
}
$buffer .= "\n";

// Alojamiento
$abono = isset($operacion->dinero_dejado) ? floatval($operacion->dinero_dejado) : 0;
$alojBruto = ($operacion->precio * $operacion->cant_noche);
$alojNeto = ($operacion->pagado == 1) ? 0 : max(0, $alojBruto - $abono);
$alojDesc = 'Alojamiento ' . $operacion->cant_noche . 'n x Hab. ' . $operacion->getHabitacion()->nombre;
if ($alojNeto > 0) {
    $buffer .= line_item($operacion->cant_noche, $alojDesc, $alojNeto, $W);
}

// Productos adicionales no pagados
$totalProd = 0;
$productos = ProcesoVentaData::getByAll($operacion->id);
if ($productos && count($productos) > 0) {
    foreach ($productos as $p) {
        if ($p->fecha_creada == NULL) {
            $sub = $p->precio * $p->cantidad;
            $totalProd += $sub;
            $buffer .= line_item($p->cantidad, $p->getProducto()->nombre, $sub, $W);
        }
    }
}

// Totales
$final = $alojNeto + $totalProd;
$subtotal = $final / 1.18;
$igv = $final - $subtotal;
$buffer .= str_repeat('-', min(32, $W)) . "\n";
$buffer .= str_pad('Subtotal', $W - 12) . str_pad(number_format($subtotal, 2, '.', ''), 12, ' ', STR_PAD_LEFT) . "\n";
$buffer .= str_pad('IGV', $W - 12) . str_pad(number_format($igv, 2, '.', ''), 12, ' ', STR_PAD_LEFT) . "\n";
$buffer .= str_pad('TOTAL', $W - 12) . str_pad(number_format($final, 2, '.', ''), 12, ' ', STR_PAD_LEFT) . "\n";
$buffer .= esc_feed(3);
if (!empty($PRINTER_OPEN_DRAWER)) { $buffer .= esc_pulse_drawer(); }
if (!empty($PRINTER_DO_CUT)) { $buffer .= esc_cut_partial(); }

// Enviar a impresora
$err = '';
$ok = send_buffer($buffer, $err);
if ($ok) {
    echo "<script>alert('Ticket enviado a impresora.'); window.location='index.php?view=recepcion';</script>";
} else {
    $msg = $err ? $err : ('No se pudo acceder a la impresora: ' . htmlspecialchars($PRINTER_TARGET));
    echo "<script>alert('" . addslashes($msg) . "'); window.location='index.php?view=imprimir_ticket&id=$id';</script>";
}

?>
