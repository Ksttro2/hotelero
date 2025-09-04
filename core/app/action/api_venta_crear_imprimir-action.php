<?php
// API: Crear venta (TICKET/BOLETA/FACTURA) e imprimir en térmica opcionalmente
// Modo de uso (POST, application/x-www-form-urlencoded o JSON):
//  - id_tipo_comprobante: 1=TICKET, 2=BOLETA, 3=FACTURA (requerido)
//  - tipo_id_cliente: 1=huesped, 2=cliente (opcional; por defecto 2)
//  - nombre_cliente: nombre del cliente si es tipo 2 (opcional)
//  - id_operacion: id de operación/habitación si es huesped (opcional)
//  - items: arreglo de items (ver más abajo) o items_json (JSON)
//      items[n][id_producto], items[n][cantidad], items[n][precio]
//  - imprimir: 1 para imprimir en térmica al terminar (opcional)
// Si 'imprimir=1', se redirige a impresión ESC/POS al finalizar.
// Helper: lee cuerpo JSON si el content-type lo indica
$raw = file_get_contents('php://input');
$payload = null;
$ct = isset($_SERVER['CONTENT_TYPE']) ? strtolower($_SERVER['CONTENT_TYPE']) : '';
if (strpos($ct, 'application/json') !== false && $raw) {
    $payload = json_decode($raw, true);
}

function pval($k, $default=null) {
    global $payload;
    if (is_array($payload) && array_key_exists($k, $payload)) return $payload[$k];
    if (isset($_POST[$k])) return $_POST[$k];
    return $default;
}

// Validación mínima
$id_tipo_comprobante = intval(pval('id_tipo_comprobante', 0));
if (!$id_tipo_comprobante) { http_response_code(400); echo json_encode(['ok'=>false,'error'=>'id_tipo_comprobante requerido']); return; }

$tipo_id_cliente = intval(pval('tipo_id_cliente', 2)); // 2=cliente natural por defecto
$nombre_cliente = trim((string)pval('nombre_cliente', ''));
$id_operacion = pval('id_operacion', null);
$imprimir = intval(pval('imprimir', 0)) === 1;

// Items
$items = [];
if (isset($_POST['items']) && is_array($_POST['items'])) {
    $items = $_POST['items'];
} elseif ($payload && isset($payload['items']) && is_array($payload['items'])) {
    $items = $payload['items'];
} else {
    $ij = pval('items_json', '');
    if ($ij) { $tmp = json_decode($ij, true); if (is_array($tmp)) { $items = $tmp; } }
}
if (!$items || !is_array($items) || count($items) === 0) { http_response_code(400); echo json_encode(['ok'=>false,'error'=>'items requerido']); return; }

// Abrir caja
if (!class_exists('CajaData')) { include_once dirname(__DIR__,2).'/app/model/CajaData.php'; }
$caja = CajaData::getAllAbierto();
if (!$caja) { http_response_code(409); echo json_encode(['ok'=>false,'error'=>'No hay caja abierta']); return; }

// Usuario
session_start();
$id_usuario = isset($_SESSION['user_id']) ? intval($_SESSION['user_id']) : 0;

// Crear cliente si aplica
$id_cliente_sql = 'NULL';
if ($tipo_id_cliente == 2 && $nombre_cliente !== '') {
    if (!class_exists('PersonaData')) { include_once dirname(__DIR__,2).'/app/model/PersonaData.php'; }
    $cli = new PersonaData();
    $cli->nombre = $nombre_cliente;
    $r = $cli->addClienteVenta();
    if (is_array($r) && isset($r[1]) && intval($r[1])>0) { $id_cliente_sql = intval($r[1]); } else { $id_cliente_sql = 'NULL'; }
}

// Calcular total
$total = 0.0;
foreach ($items as $it) {
    $pid = isset($it['id_producto']) ? intval($it['id_producto']) : 0;
    $cant = isset($it['cantidad']) ? floatval($it['cantidad']) : 0;
    $precio = isset($it['precio']) ? floatval($it['precio']) : 0;
    if ($pid <= 0 || $cant <= 0 || $precio < 0) { http_response_code(400); echo json_encode(['ok'=>false,'error'=>'item inválido']); return; }
    $total += ($cant * $precio);
}

// Crear venta
if (!class_exists('VentaData')) { include_once dirname(__DIR__,2).'/app/model/VentaData.php'; }
$venta = new VentaData();
$venta->id_tipo_comprobante = $id_tipo_comprobante;
$venta->id_tipo_pago = 1;
$venta->total = $total;
$venta->id_usuario = $id_usuario;
$venta->id_caja = $caja->id;
if ($tipo_id_cliente == 2) { $venta->id_proveedor = ($id_cliente_sql==='NULL') ? 'NULL' : $id_cliente_sql; }
if ($tipo_id_cliente == 1) { $venta->id_proveedor = 'NULL'; }
$res = ($tipo_id_cliente==1) ? $venta->addVentaHuesped() : $venta->addVenta();
if (!is_array($res) || !isset($res[1]) || intval($res[1])<=0) { http_response_code(500); echo json_encode(['ok'=>false,'error'=>'No se pudo crear la venta']); return; }
$id_venta = intval($res[1]);

// Registrar items
if (!class_exists('ProcesoVentaData')) { include_once dirname(__DIR__,2).'/app/model/ProcesoVentaData.php'; }
foreach ($items as $it) {
    $p = new ProcesoVentaData();
    $p->id_producto = intval($it['id_producto']);
    $p->id_operacion = ($tipo_id_cliente==1 && $id_operacion) ? intval($id_operacion) : 'NULL';
    $p->id_venta = $id_venta;
    $p->cantidad = floatval($it['cantidad']);
    $p->precio = floatval($it['precio']);
    $p->id_usuario = $id_usuario;
    $p->id_caja = $caja->id;
    $p->add();
}

// Respuesta / impresión
if ($imprimir) {
    // Redirigir a impresión térmica para visualizar el formato en la impresora
    header('Location: index.php?action=print_venta_escpos&id='.$id_venta);
    exit;
} else {
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(['ok'=>true,'id_venta'=>$id_venta]);
}

?>
