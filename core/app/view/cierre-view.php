<?php
// Resumen de cierre: totales por caja abierta (habitaciones, reservas/abonos, productos) y gráficos
$caja = CajaData::getAllAbierto();
?>
<div class="row">
  <section class="content-header">
    <ol class="breadcrumb">
      <li><a href="index.php?view=reserva"><i class="fa fa-home"></i> Inicio</a></li>
      <li class="active">Cierre</li>
    </ol>
  </section>
</div>

<div class="row">
  <div class="col-md-12">
    <section class="tile">
      <div class="tile-header dvd dvd-btm">
        <h1 class="custom-font"><strong>RESUMEN</strong> DE CIERRE</h1>
      </div>
      <div class="tile-body">
        <?php if(!$caja){ ?>
          <div class="alert alert-warning">No hay una caja abierta. Abra caja para ver el resumen de cierre.</div>
        <?php } else { ?>
          <?php
            $id_caja = $caja->id;
            // Ingresos hospedaje (pagados)
            $ingHosp = ProcesoData::getIngresoCaja($id_caja);
            $total_hospedaje = 0;
            foreach($ingHosp as $p){
              if(isset($p->total) && $p->total !== null){
                $total_hospedaje += floatval($p->total);
              }else if(isset($p->precio) && isset($p->cant_noche)){
                $total_hospedaje += floatval($p->precio) * floatval($p->cant_noche);
              }
            }
            // Reservas abonadas en esta caja
            $resAbonos = ProcesoData::getReservasAbonadasCaja($id_caja);
            $total_reservas_abonos = 0;
            foreach($resAbonos as $r){ $total_reservas_abonos += floatval($r->dinero_dejado); }
            // Ventas de productos en esta caja
            $ventasProd = ProcesoVentaData::getIngresoCaja($id_caja);
            $total_productos = 0;
            $top_map = [];
            foreach($ventasProd as $v){
              $total_productos += floatval($v->precio) * floatval($v->cantidad);
              if(!isset($top_map[$v->id_producto])){ $top_map[$v->id_producto] = 0; }
              $top_map[$v->id_producto] += floatval($v->cantidad);
            }
            // Producto más vendido
            $top_id = null; $top_qty = 0; $top_name = '';
            foreach($top_map as $pid=>$q){ if($q>$top_qty){ $top_qty=$q; $top_id=$pid; } }
            if($top_id){ $pobj = ProductoData::getById($top_id); $top_name = $pobj ? $pobj->nombre : ('ID '.$top_id); }
            $total_cierre = $total_hospedaje + $total_reservas_abonos + $total_productos;
          ?>
          <div class="row" style="margin-bottom:15px;">
            <div class="col-sm-3"><div class="alert alert-success"><strong>Total cierre:</strong><br>S/ <?php echo number_format($total_cierre,2,'.',','); ?></div></div>
            <div class="col-sm-3"><div class="alert alert-info"><strong>Habitaciones pagadas:</strong><br>S/ <?php echo number_format($total_hospedaje,2,'.',','); ?></div></div>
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
              <div id="chart-pie" style="height:300px"></div>
            </div>
            <div class="col-sm-6">
              <h4>Top productos (cantidad)</h4>
              <div id="chart-bar" style="height:300px"></div>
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
              $.plot($('#chart-pie'), pieData, { series:{ pie:{ show:true, label:{ show:true } } }, legend:{ show:true } });
              var bars = [];
              <?php if(!empty($top_map)){ $i=0; foreach($top_map as $pid=>$q){ $pn = ProductoData::getById($pid); $nm = $pn? $pn->nombre : ('ID '.$pid); ?>
                bars.push([<?php echo json_encode($nm); ?>, <?php echo json_encode($q); ?>]);
              <?php } } ?>
              $.plot('#chart-bar', [ { data: bars, bars:{ show:true, barWidth:0.6, align:'center' }, color:'#5bc0de' } ], { xaxis:{ mode:'categories', tickLength:0 } });
            })();
          </script>
        <?php } ?>
      </div>
    </section>
  </div>
</div>

