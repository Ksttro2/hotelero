<?php
// Acción para registrar una entrada de stock (ajuste rápido)
if(!isset($_SESSION["user_id"])){
  echo "<script>alert('Debe iniciar sesión'); window.location='index.php';</script>"; return;
}

$caja = CajaData::getAllAbierto();
if(!$caja){
  echo "<script>alert('Debe abrir caja para registrar movimientos de inventario'); window.location='index.php?view=apertura_caja';</script>"; return;
}

if($_SERVER['REQUEST_METHOD']==='POST'){
  $id_producto = isset($_POST['id_producto']) ? intval($_POST['id_producto']) : 0;
  $cantidad = isset($_POST['cantidad']) ? intval($_POST['cantidad']) : 0;
  $precio = isset($_POST['precio_compra']) && $_POST['precio_compra']!=='' ? floatval($_POST['precio_compra']) : 0;
  if($id_producto<=0 || $cantidad<=0){
    echo "<script>alert('Datos inválidos'); window.history.back();</script>"; return;
  }

  $pv = new ProcesoVentaData();
  $pv->id_producto = $id_producto;
  $pv->id_venta = 'NULL';
  $pv->id_operacion = 'NULL';
  $pv->cantidad = $cantidad;
  $pv->precio = $precio; // opcional, solo referencia de costo
  $pv->id_caja = $caja->id;
  $pv->id_usuario = $_SESSION['user_id'];
  $pv->tipo_operacion = 2; // entrada
  $pv->addCompra();

  echo "<script>alert('Entrada registrada'); window.location='index.php?view=kardex';</script>"; return;
}

echo "<script>window.location='index.php?view=ajuste_stock';</script>";

?>

