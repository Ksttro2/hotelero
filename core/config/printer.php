<?php
// ConfiguraciÃ³n de impresora tÃ©rmica ESC/POS
// Ajusta estos valores segÃºn tu entorno Windows

// Nombre o ruta compartida de la impresora (ejemplos):
//  - "\\\\localhost\\XP-80C" (impresora compartida en el equipo local)
//  - "LPT1:" (si estÃ¡ mapeada al puerto LPT1)
//  - "\\\\NOMBRE-PC\\NOMBRE-IMPRESORA"
$PRINTER_TARGET = ""; // Deja vacío si prefieres indicar solo el nombre compartido

// Si prefieres escribir solo el nombre compartido (sin \\PC\), indícalo aquí.
// Ej.: $PRINTER_SHARE_NAME = 'XP-80C'; construirá \\localhost\XP-80C automáticamente si PRINTER_TARGET está vacío.
$PRINTER_SHARE_NAME = 'XP-80C';

// Activar corte de papel al final
$PRINTER_DO_CUT = true;

// Activar pulso para abrir el cajÃ³n (conectado al RJ11 de la impresora)
$PRINTER_OPEN_DRAWER = true;

// Ancho de papel (en caracteres). 80mm: 48 o 56; 58mm: 32 o 42.
$PRINTER_CHARS_PER_LINE = 48;

// Impresión directa por IP (RAW 9100). Si se define una IP, se intentará esta vía primero.
// Útil para evitar problemas de permisos en recursos compartidos de Windows.
$PRINTER_IP = '';
$PRINTER_IP_PORT = 9100;

// Depuración: habilitar mensajes detallados desde las acciones de impresión.
$PRINTER_DEBUG = true;

// Intentar puerto local como fallback (requiere mapear LPT1 a la impresora compartida)
// Para mapear: ejecutar en CMD (Administrador):
//   net use LPT1 \\localhost\XP-80C /persistent:yes
// y dejar PRINTER_FALLBACK_PORT = 'LPT1:'
$PRINTER_TRY_FALLBACK_PORT = true;
$PRINTER_FALLBACK_PORT = 'LPT1:';

?>
