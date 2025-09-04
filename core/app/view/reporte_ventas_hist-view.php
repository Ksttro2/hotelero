<?php
date_default_timezone_set('America/Lima');
$from = isset($_GET['from']) && $_GET['from']!='' ? $_GET['from'] : date('Y-m-01');
$to = isset($_GET['to']) && $_GET['to']!='' ? $_GET['to'] : date('Y-m-d');

function q($sql){ $q=Executor::doit($sql); return $q && $q[0] ? $q[0] : null; }

// Obtener días en rango
$period = [];
$start = strtotime($from); $end = strtotime($to);
if($start>$end){ $tmp=$start; $start=$end; $end=$tmp; }
for($t=$start; $t<=$end; $t+=86400){ $period[] = date('Y-m-d',$t); }

// Precalcular totales por día
$rows = [];
$sumHosp=0; $sumProd=0; $sumTotal=0;
foreach($period as $d){
  // Hospedaje neto del día (precio*noches - abono), solo procesos pagados con salida ese día
  $hrow = q("SELECT COALESCE(SUM(GREATEST(0, (precio*cant_noche) - COALESCE(dinero_dejado,0))),0) AS s FROM proceso WHERE pagado=1 AND DATE(fecha_salida)='".$d."'");
  $hosp = $hrow? (float)$hrow->fetch_assoc()['s'] : 0;
  // Ventas de productos cobradas ese día
  $prow = q("SELECT COALESCE(SUM(cantidad*precio),0) AS s FROM proceso_venta WHERE tipo_operacion=1 AND fecha_creada IS NOT NULL AND DATE(fecha_creada)='".$d."'");
  $prod = $prow? (float)$prow->fetch_assoc()['s'] : 0;
  $rows[] = [ 'date'=>$d, 'hosp'=>$hosp, 'prod'=>$prod, 'tot'=>$hosp+$prod ];
  $sumHosp += $hosp; $sumProd += $prod; $sumTotal += ($hosp+$prod);
}
?>
<div class="row">
  <section class="content-header">
    <h3><span class="fa fa-line-chart"></span> Ventas históricas</h3>
    <ol class="breadcrumb">
      <li><a href="index.php?view=reserva"><i class="fa fa-home"></i> Inicio</a></li>
      <li class="active">Ventas históricas</li>
    </ol>
  </section>
</div>

<div class="row">
  <div class="col-md-12">
    <section class="tile">
      <div class="tile-header dvd dvd-btm">
        <h1 class="custom-font"><strong>Resumen</strong> por día</h1>
      </div>
      <div class="tile-body">
        <form class="form-inline" method="get" action="index.php">
          <input type="hidden" name="view" value="reporte_ventas_hist">
          <div class="form-group">
            <label>Desde</label>
            <input type="date" class="form-control" name="from" value="<?php echo htmlspecialchars($from); ?>">
          </div>
          <div class="form-group" style="margin-left:10px;">
            <label>Hasta</label>
            <input type="date" class="form-control" name="to" value="<?php echo htmlspecialchars($to); ?>">
          </div>
          <button type="submit" class="btn btn-primary" style="margin-left:10px;"><i class="fa fa-search"></i> Filtrar</button>
        </form>
        <br>
        <table class="table table-bordered table-hover">
          <thead style="background-color:#d2d6de;color:#000;">
            <tr>
              <th>Fecha</th>
              <th>Hospedaje (neto)</th>
              <th>Productos</th>
              <th>Total día</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach($rows as $r): ?>
            <tr>
              <td><?php echo $r['date']; ?></td>
              <td>S/ <?php echo number_format($r['hosp'],2,'.',','); ?></td>
              <td>S/ <?php echo number_format($r['prod'],2,'.',','); ?></td>
              <td><b>S/ <?php echo number_format($r['tot'],2,'.',','); ?></b></td>
            </tr>
            <?php endforeach; ?>
          </tbody>
          <tfoot style="background-color:#eee;">
            <tr>
              <th>Total</th>
              <th>S/ <?php echo number_format($sumHosp,2,'.',','); ?></th>
              <th>S/ <?php echo number_format($sumProd,2,'.',','); ?></th>
              <th><b>S/ <?php echo number_format($sumTotal,2,'.',','); ?></b></th>
            </tr>
          </tfoot>
        </table>
      </div>
    </section>
  </div>
</div>

<?php
// Resumen mensual del rango
$mHosp = 0; $mProd=0; $mEgr=0; $mNet=0;
$qr = q("SELECT COALESCE(SUM(GREATEST(0,(precio*cant_noche)-COALESCE(dinero_dejado,0))),0) s FROM proceso WHERE pagado=1 AND DATE(fecha_salida) BETWEEN '".$from."' AND '".$to."'");
if($qr){ $mHosp = (float)$qr->fetch_assoc()['s']; }
$qr = q("SELECT COALESCE(SUM(cantidad*precio),0) s FROM proceso_venta WHERE tipo_operacion=1 AND fecha_creada IS NOT NULL AND DATE(fecha_creada) BETWEEN '".$from."' AND '".$to."'");
if($qr){ $mProd = (float)$qr->fetch_assoc()['s']; }
$qr = q("SELECT COALESCE(SUM(precio),0) s FROM gasto WHERE fecha BETWEEN '".$from."' AND '".$to."'");
if($qr){ $mEgr = (float)$qr->fetch_assoc()['s']; }
$mNet = $mHosp + $mProd - $mEgr;
?>
<div class="row">
  <div class="col-md-12">
    <section class="tile">
      <div class="tile-header dvd dvd-btm">
        <h1 class="custom-font"><strong>Resumen</strong> del período</h1>
      </div>
      <div class="tile-body">
        <div class="row">
          <div class="col-sm-3"><div class="alert alert-info">Hospedaje: <b>S/ <?php echo number_format($mHosp,2,'.',','); ?></b></div></div>
          <div class="col-sm-3"><div class="alert alert-success">Productos: <b>S/ <?php echo number_format($mProd,2,'.',','); ?></b></div></div>
          <div class="col-sm-3"><div class="alert alert-warning">Egresos: <b>S/ <?php echo number_format($mEgr,2,'.',','); ?></b></div></div>
          <div class="col-sm-3"><div class="alert alert-primary">Neto: <b>S/ <?php echo number_format($mNet,2,'.',','); ?></b></div></div>
        </div>
      </div>
    </section>
  </div>
</div>

