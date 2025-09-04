<?php
// Resumen general (todas las ventas) solo para admin
if(!isset($_SESSION['user_id'])){ echo "<div class='alert alert-danger'>Debe iniciar sesión.</div>"; return; }
$u = UserData::getById($_SESSION['user_id']);
if(!$u || intval($u->is_admin) != 1){ echo "<div class='alert alert-warning'>Acceso restringido. Solo administradores.</div>"; return; }

$db = new Database();
$pdo = $db->connect1();

// Cajas cerradas: considerar SOLO ventas asociadas a cajas con cierre (excluye monto de apertura)
$cajas_cerradas = [];
try{
    $st = $pdo->prepare("SELECT id FROM caja WHERE (fecha_cierre IS NOT NULL) OR (estado=0)");
    $st->execute();
    while($r=$st->fetch(PDO::FETCH_ASSOC)){ $cajas_cerradas[] = intval($r['id']); }
}catch(Exception $e){ }

$in_ids = 'NULL';
if(!empty($cajas_cerradas)){
    $in_ids = implode(',', array_map('intval',$cajas_cerradas));
}

// Totales hospedaje (checkout/pagado) dentro de cajas cerradas
$total_hospedaje = 0; $total_reservas_abonos = 0; $total_productos = 0; $top = [];
if($in_ids !== 'NULL'){
  try{
      $sql = "SELECT total, precio, cant_noche, pagado, estado FROM proceso WHERE id_caja IN ($in_ids)";
      $st = $pdo->prepare($sql);
      $st->execute();
      while($r = $st->fetch(PDO::FETCH_ASSOC)){
          $is_checkout = (isset($r['estado']) && strval($r['estado'])==='1');
          $is_pagado = (isset($r['pagado']) && intval($r['pagado'])===1);
          if($is_checkout || $is_pagado){
              if(isset($r['total']) && $r['total']!==null){ $total_hospedaje += floatval($r['total']); }
              else if(isset($r['precio']) && isset($r['cant_noche'])){ $total_hospedaje += floatval($r['precio'])*floatval($r['cant_noche']); }
          }
      }
  }catch(Exception $e){ }
  try{
      $st = $pdo->prepare("SELECT SUM(dinero_dejado) as abonos FROM proceso WHERE dinero_dejado>0 AND id_caja IN ($in_ids)");
      $st->execute(); $row = $st->fetch(PDO::FETCH_ASSOC);
      if($row && isset($row['abonos'])){ $total_reservas_abonos = floatval($row['abonos']); }
  }catch(Exception $e){ }
  // Productos
  try{
      $st = $pdo->prepare("SELECT id_producto, cantidad, precio FROM proceso_venta WHERE tipo_operacion=1 AND id_caja IN ($in_ids)");
      $st->execute();
      while($r=$st->fetch(PDO::FETCH_ASSOC)){
          $total_productos += floatval($r['precio'])*floatval($r['cantidad']);
          $pid = intval($r['id_producto']);
          if(!isset($top[$pid])) $top[$pid]=0; $top[$pid]+= floatval($r['cantidad']);
      }
  }catch(Exception $e){ }
}

$top_id = null; $top_qty = 0; $top_name='';
foreach($top as $pid=>$q){ if($q>$top_qty){ $top_qty=$q; $top_id=$pid; } }
if($top_id){ $p = ProductoData::getById($top_id); $top_name = $p? $p->nombre : ('ID '.$top_id); }

// Total neto de cierres (sin apertura): sumar monto_cierre de cajas cerradas
$total_cajas_cerradas_neto = 0;
try{
  $st = $pdo->prepare("SELECT SUM(monto_cierre) AS neto FROM caja WHERE estado=0");
  $st->execute();
  $row = $st->fetch(PDO::FETCH_ASSOC);
  if($row && isset($row['neto'])){ $total_cajas_cerradas_neto = floatval($row['neto']); }
}catch(Exception $e){ }

$total_general = $total_hospedaje + $total_reservas_abonos + $total_productos;
?>

<div class="row">
  <section class="content-header">
    <ol class="breadcrumb">
      <li><a href="index.php?view=reserva"><i class="fa fa-home"></i> Inicio</a></li>
      <li class="active">Resumen General</li>
    </ol>
  </section>
</div>

<div class="row">
  <div class="col-md-12">
    <section class="tile">
      <div class="tile-header dvd dvd-btm">
        <h1 class="custom-font"><strong>RESUMEN</strong> GENERAL</h1>
      </div>
      <div class="tile-body">
        <div class="row" style="margin-bottom:15px;">
          <div class="col-sm-3"><div class="alert alert-success"><strong>Total neto (cajas cerradas, sin apertura):</strong><br>S/ <?php echo number_format($total_cajas_cerradas_neto,2,'.',','); ?></div></div>
          <div class="col-sm-3"><div class="alert alert-info"><strong>Habitaciones (checkout/pagado):</strong><br>S/ <?php echo number_format($total_hospedaje,2,'.',','); ?></div></div>
          <div class="col-sm-3"><div class="alert alert-warning"><strong>Abonos reservas:</strong><br>S/ <?php echo number_format($total_reservas_abonos,2,'.',','); ?></div></div>
          <div class="col-sm-3"><div class="alert alert-primary"><strong>Ventas productos:</strong><br>S/ <?php echo number_format($total_productos,2,'.',','); ?></div></div>
        </div>
        <div class="row" style="margin-bottom:10px;">
          <div class="col-sm-12">
            <div class="alert alert-default"><strong>Producto más vendido:</strong> <?php echo $top_name?>(<?php echo $top_qty; ?> uds)</div>
          </div>
        </div>
        <div class="row">
          <div class="col-sm-6">
            <h4>Distribución de ingresos</h4>
            <div id="chart-pie-g" style="height:320px"></div>
          </div>
          <div class="col-sm-6">
            <h4>Top productos (cantidad)</h4>
            <div id="chart-bar-g" style="height:320px"></div>
          </div>
        </div>
        <script src="assets/js/vendor/flot/jquery.flot.min.js"></script>
        <script src="assets/js/vendor/flot/jquery.flot.pie.min.js"></script>
        <script src="assets/js/vendor/flot/jquery.flot.categories.min.js"></script>
        <script>
          (function(){
            var pieData = [
              { label:'Habitaciones', data: <?php echo json_encode($total_hospedaje); ?> },
              { label:'Reservas (abonos)', data: <?php echo json_encode($total_reservas_abonos); ?> },
              { label:'Productos', data: <?php echo json_encode($total_productos); ?> }
            ];
            $.plot($('#chart-pie-g'), pieData, { series:{ pie:{ show:true, label:{ show:true } } }, legend:{ show:true } });
            var bars = [];
            <?php if(!empty($top)){ foreach($top as $pid=>$q){ $pn = ProductoData::getById($pid); $nm = $pn? $pn->nombre : ('ID '.$pid); ?>
              bars.push([<?php echo json_encode($nm); ?>, <?php echo json_encode($q); ?>]);
            <?php } } ?>
            $.plot('#chart-bar-g', [ { data: bars, bars:{ show:true, barWidth:0.6, align:'center' }, color:'#5bc0de' } ], { xaxis:{ mode:'categories', tickLength:0 } });
          })();
        </script>
      </div>
    </section>
  </div>
</div>
