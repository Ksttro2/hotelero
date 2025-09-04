<?php
// Prueba de impresión ESC/POS (encabezado, corte y apertura de cajón)

require_once dirname(__DIR__, 2) . '/config/printer.php';

function esc_init() { return "\x1B@"; }
function esc_align($mode) { return "\x1Ba" . chr($mode); }
function esc_emph($on) { return "\x1B" . ($on ? "E\x01" : "E\x00"); }
function esc_dh($on) { return "\x1B" . ($on ? "!\x10" : "!\x00"); }
function esc_cut_partial() { return "\x1D\x56\x01"; }
function esc_pulse_drawer() { return "\x1B\x70\x00\x19\xFA"; }

function send_buffer($buffer, &$error = '') {
    global $PRINTER_IP, $PRINTER_IP_PORT, $PRINTER_TARGET, $PRINTER_SHARE_NAME, $PRINTER_TRY_FALLBACK_PORT, $PRINTER_FALLBACK_PORT;
    $attempted = false;
    // Intento 0: IP directa (RAW 9100)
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
    // Intento 1: fopen al recurso compartido o puerto local (LPT1:, PRN:)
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
        // Intento 2: copia binaria con cmd (Windows)
        $tmp = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'test_escpos_' . time() . '.bin';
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
    // Intento 3: puerto local mapeado (LPT1:)
    if (empty($error) && !empty($PRINTER_TRY_FALLBACK_PORT) && !empty($PRINTER_FALLBACK_PORT)) {
        $attempted = true;
        set_error_handler(function($errno,$errstr){});
        $fp = @fopen($PRINTER_FALLBACK_PORT, 'wb');
        if ($fp) {
            $ok = (@fwrite($fp, $buffer) !== false);
            @fclose($fp);
            restore_error_handler();
            if ($ok) return true;
        } else { restore_error_handler(); }
    }
    if (!$attempted) {
        $error = 'Configuración inválida: defina PRINTER_IP o PRINTER_TARGET.';
    }
    return false;
}

$W = isset($PRINTER_CHARS_PER_LINE) ? intval($PRINTER_CHARS_PER_LINE) : 32;

$buf = '';
$buf .= esc_init();
$buf .= esc_align(1) . esc_emph(true) . esc_dh(true);
$buf .= "PRUEBA DE IMPRESION\n";
$buf .= esc_emph(false) . esc_dh(false);
$buf .= str_repeat('-', min(32, $W)) . "\n";
$buf .= esc_align(0);
$buf .= "Fecha: " . date('Y-m-d H:i:s') . "\n";
$buf .= "Ancho: " . $W . " columnas\n";
$buf .= "Corte: " . (!empty($PRINTER_DO_CUT) ? 'ON' : 'OFF') . "\n";
$buf .= "Cajon: " . (!empty($PRINTER_OPEN_DRAWER) ? 'ON' : 'OFF') . "\n\n";
$buf .= "Linea 1 de ejemplo\n";
$buf .= "Linea 2 de ejemplo\n\n";
if (!empty($PRINTER_OPEN_DRAWER)) { $buf .= esc_pulse_drawer(); }
if (!empty($PRINTER_DO_CUT)) { $buf .= esc_cut_partial(); }

$err = '';
$ok = send_buffer($buf, $err);
if ($ok) {
    echo "<script>alert('Prueba enviada a la impresora.'); window.location='index.php?view=recepcion';</script>";
} else {
    $msg = 'No se pudo imprimir.';
    if (!empty($PRINTER_DEBUG) && !empty($err)) { $msg .= "\\n" . addslashes($err); }
    echo "<script>alert('".$msg."'); window.location='index.php?view=recepcion';</script>";
}

?>
