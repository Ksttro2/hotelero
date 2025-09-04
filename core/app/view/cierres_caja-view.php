<?php
date_default_timezone_set('America/Lima');
$cajas = CajaData::getAll();
?>
<div class="row">
  <section class="content-header">
    <h3><span class="fa fa-archive"></span> Cierres de caja</h3>
    <ol class="breadcrumb">
      <li><a href="index.php?view=reserva"><i class="fa fa-home"></i> Inicio</a></li>
      <li class="active">Cierres de caja</li>
    </ol>
  </section>
</div>

<div class="row">
  <div class="col-md-12">
    <section class="tile">
      <div class="tile-header dvd dvd-btm">
        <h1 class="custom-font"><strong>Historial</strong> de cierres</h1>
      </div>
      <div class="tile-body">
        <?php if($cajas && count($cajas)>0): ?>
        <table class="table table-bordered table-hover">
          <thead style="background-color:#d2d6de;color:#000;">
            <tr>
              <th>ID</th>
              <th>Usuario</th>
              <th>Apertura</th>
              <th>Cierre</th>
              <th>Monto apertura</th>
              <th>Monto cierre</th>
              <th>Estado</th>
              <th>PDF</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach($cajas as $c): ?>
            <tr>
              <td><?php echo $c->id; ?></td>
              <td><?php echo $c->getUsuario() ? $c->getUsuario()->name : '-'; ?></td>
              <td><?php echo $c->fecha_apertura; ?></td>
              <td><?php echo $c->fecha_cierre ? $c->fecha_cierre : '-'; ?></td>
              <td>S/ <?php echo number_format((float)$c->monto_apertura,2,'.',','); ?></td>
              <td>S/ <?php echo number_format((float)$c->monto_cierre,2,'.',','); ?></td>
              <td><?php echo ($c->estado==1?'Abierta':'Cerrada'); ?></td>
              <td><a class="btn btn-xs btn-default" target="_blank" href="reporte/pdf/documentos/reporte_caja.php?id=<?php echo $c->id; ?>"><i class="fa fa-file-pdf-o"></i> Ver</a></td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
        <?php else: ?>
          <h4 class="alert alert-info">No hay registros.</h4>
        <?php endif; ?>
      </div>
    </section>
  </div>
</div>

