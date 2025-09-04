<?php
// Imprimir comprobante de venta en impresora térmica ESC/POS (XP-80C)

if (!isset($_GET['id'])) {
    http_response_code(400);
    echo "Falta parámetro id";
    return;
}

$id = intval($_GET['id']);

$venta = VentaData::getById($id);
if (!$venta) {
    http_response_code(404);
    echo "Venta no encontrada";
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

// Utilidades ESC/POS
function esc_init() { return "\x1B@"; }
function esc_align($m) { return "\x1Ba" . chr($m); }
function esc_emph($on) { return "\x1B" . ($on ? "E\x01" : "E\x00"); }
function esc_dh($on) { return "\x1B" . ($on ? "!\x10" : "!\x00"); }
function esc_cut_partial() { return "\x1D\x56\x01"; }
function esc_pulse_drawer() { return "\x1B\x70\x00\x19\xFA"; }

function wrap_text($t, $w) {
    $out = [];
    foreach (preg_split("/(\r?\n)/", $t) as $p) {
        $p = trim($p);
        if ($p === '') { $out[] = ''; continue; }
        $out = array_merge($out, explode("\n", wordwrap($p, $w, "\n", true)));
    }
    return $out;
}

function line_item($qty, $name, $price, $width) {
    $qty = (string)$qty;
    $price = number_format($price, 2, '.', '');
    $left = $qty . ' ';
    $right = $price;
    $wname = max(0, $width - strlen($left) - strlen($right) - 1);
    $wrapped = wrap_text($name, $wname);
    $buf = '';
    foreach ($wrapped as $i => $ln) {
        if ($i === 0) {
            $buf .= $left . str_pad($ln, $wname) . ' ' . $right . "\n";
        } else {
            $buf .= str_repeat(' ', strlen($left)) . str_pad($ln, $wname) . "\n";
        }
    }
    return $buf;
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
    $target = $PRINTER_TARGET;
    if (empty($target) && !empty($PRINTER_SHARE_NAME)) {
        $target = "\\\\localhost\\" . $PRINTER_SHARE_NAME;
    }
    if (!empty($target)) {
        $attempted = true;
        set_error_handler(function($errno,$errstr){});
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
        $tmp = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'venta_' . time() . '.bin';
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

$W = isset($PRINTER_CHARS_PER_LINE) ? intval($PRINTER_CHARS_PER_LINE) : 32;

$buffer = '';
$buffer .= esc_init();
$buffer .= esc_align(1) . esc_emph(true) . esc_dh(true);
$titulo = 'VENTA';
if (isset($venta->id_tipo_comprobante)) {
    if ($venta->id_tipo_comprobante == 1) $titulo = 'TICKET';
    elseif ($venta->id_tipo_comprobante == 2) $titulo = 'BOLETA';
    elseif ($venta->id_tipo_comprobante == 3) $titulo = 'FACTURA';
}
$buffer .= ($empresaNombre ? $empresaNombre : $titulo) . "\n";
$buffer .= esc_emph(false) . esc_dh(false);
if ($empresaRnc) { $buffer .= "RUC: " . $empresaRnc . "\n"; }
if ($empresaDireccion) { foreach (wrap_text($empresaDireccion, $W) as $ln) { $buffer .= $ln . "\n"; } }
if ($empresaTelefono) { $buffer .= "Tel: " . $empresaTelefono . "\n"; }
$buffer .= str_repeat('-', min(32, $W)) . "\n";

$buffer .= esc_align(0);
$buffer .= "Comprobante: #" . str_pad($venta->id, 5, '0', STR_PAD_LEFT) . "\n";
$buffer .= "Fecha: " . (isset($venta->fecha_creada) ? $venta->fecha_creada : date('Y-m-d H:i:s')) . "\n";
if (isset($venta->id_proveedor) && $venta->id_proveedor) {
    $cli = $venta->getProveedor();
    if ($cli) { $buffer .= "Cliente: " . $cli->nombre . "\n"; }
}
$buffer .= "\n";

// Items
$items = ProcesoVentaData::getByAllCompra($venta->id);
$suma = 0;
if ($items && count($items) > 0) {
    foreach ($items as $it) {
        $sub = $it->precio * $it->cantidad;
        $suma += $sub;
        $buffer .= line_item($it->cantidad, $it->getProducto()->nombre, $sub, $W);
    }
}

// Total (usar total guardado si existe)
$final = isset($venta->total) ? floatval($venta->total) : $suma;
$subtotal = $final / 1.18;
$igv = $final - $subtotal;
$buffer .= str_repeat('-', min(32, $W)) . "\n";
$buffer .= str_pad('Subtotal', $W - 12) . str_pad(number_format($subtotal, 2, '.', ''), 12, ' ', STR_PAD_LEFT) . "\n";
$buffer .= str_pad('IGV', $W - 12) . str_pad(number_format($igv, 2, '.', ''), 12, ' ', STR_PAD_LEFT) . "\n";
$buffer .= str_pad('TOTAL', $W - 12) . str_pad(number_format($final, 2, '.', ''), 12, ' ', STR_PAD_LEFT) . "\n";
$buffer .= "\nGracias por su compra\n";
$buffer .= "\n\n\n";
if (!empty($PRINTER_OPEN_DRAWER)) { $buffer .= esc_pulse_drawer(); }
if (!empty($PRINTER_DO_CUT)) { $buffer .= esc_cut_partial(); }

// Enviar a impresora
$err = '';
$ok = send_buffer($buffer, $err);
if ($ok) {
    echo "<script>alert('Comprobante enviado a la impresora.'); window.location='index.php?view=venta';</script>";
} else {
    $msg = !empty($err) ? $err : ('No se pudo imprimir en ' . htmlspecialchars($PRINTER_TARGET) . '. Verifique el uso compartido.');
    echo "<script>alert('".$msg."'); window.location='index.php?view=venta';</script>";
}

?>
