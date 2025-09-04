<?php
ob_start();
session_start();
// Reducir avisos para evitar ruido en PDF
@ini_set('display_errors', 0);
@error_reporting(E_ERROR | E_PARSE);

/* Connect To Database*/
include "../../../core/autoload.php";
include "../../../core/app/model/ProcesoData.php";
include "../../../core/app/model/PersonaData.php";
include "../../../core/app/model/UserData.php";
include "../../../core/app/model/ProcesoVentaData.php";
include "../../../core/app/model/HabitacionData.php";
include "../../../core/app/model/ProductoData.php";
include "../../../core/app/model/CajaData.php";

require_once(dirname(__FILE__).'/../html2pdf.class.php');

// Validar ID de caja antes de renderizar
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if($id<=0 || !CajaData::getById($id)){
    echo 'Caja no encontrada o ID inválido';
    exit;
}

include(dirname(__FILE__).'/reporte_caja/reporte_caja_html.php');
$content = ob_get_clean();

try {
    $html2pdf = new HTML2PDF('P', 'LETTER', 'es', true, 'UTF-8', array(0, 0, 0, 0));
    $html2pdf->pdf->SetDisplayMode('fullpage');
    $html2pdf->writeHTML($content, false);
    $html2pdf->Output('reporte_caja.pdf');
} catch(HTML2PDF_exception $e) {
    echo 'Error al generar PDF: '.$e->getMessage();
    exit;
}
