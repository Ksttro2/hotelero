<?php
// Vista simple para agregar entrada de stock (ajuste) a un producto existente
date_default_timezone_set('America/Lima');
if(!isset($_SESSION["user_id"])){
  echo "<script>alert('Debe iniciar sesión'); window.location='index.php';</script>"; return;
}
?>

<div class="row">
  <section class="content-header">
    <ol class="breadcrumb">
      <li><a href="index.php?view=reserva"><i class="fa fa-home"></i> Inicio</a></li>
      <li><a href="#">Inventario</a></li>
      <li class="active">Ajuste de stock</li>
    </ol>
  </section>
</div>

<div class="row">
  <div class="col-md-6 col-md-offset-3">
    <section class="tile">
      <div class="tile-header dvd dvd-btm">
        <h3 class="tile-title">Entrada rápida de stock</h3>
      </div>
      <div class="tile-body">
        <form method="post" action="index.php?action=ajuste_stock">
          <div class="form-group">
            <label>Producto</label>
            <select class="form-control" name="id_producto" required>
              <option value="">-- Seleccione --</option>
              <?php $prods = ProductoData::getAll(); foreach($prods as $p): ?>
                <option value="<?php echo $p->id; ?>"><?php echo $p->nombre; ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="form-group">
            <label>Cantidad a ingresar</label>
            <input type="number" min="1" class="form-control" name="cantidad" required>
          </div>
          <div class="form-group">
            <label>Precio de compra (opcional)</label>
            <input type="number" step="0.01" min="0" class="form-control" name="precio_compra" placeholder="0.00">
          </div>
          <div class="form-group">
            <button type="submit" class="btn btn-success"><i class="fa fa-plus"></i> Guardar entrada</button>
            <a href="index.php?view=kardex" class="btn btn-default">Ver Kardex</a>
          </div>
        </form>
      </div>
    </section>
  </div>
</div>

