<?php $venta = VentaData::getById($_GET['id']);
    if($venta){ ?>
            <section id="content">
                <div class="page page-shop-single-order">
                    <div class="pageheader">
                        <h2>FACTURA <span>Generar e imprimir</span></h2>
                        <div class="page-bar">
                            <ul class="page-breadcrumb">
                                <li>
                                    <a href="index.php?view=venta"><i class="fa fa-home"></i> Venta</a>
                                </li>
                                <li>
                                    <a href="#">Factura</a>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="pagecontent">
                        <td style="width: 20%; text-align: center"> <img style="width: 10%;" src="img/Logo.jpg" alt="Logo"><br /></td>
                        <br><br>
                        <div class="add-nav">
                            <div class="nav-heading">
                                <h3>FACTURA NRO : <strong class="text-greensea">#<?php echo str_pad($venta->id,5,'0',STR_PAD_LEFT); ?></strong></h3>
                                <span class="controls pull-right">
                                  <a href="index.php?view=venta" class="btn btn-ef btn-ef-1 btn-ef-1-default btn-ef-1a btn-rounded-20 mr-5" data-toggle="tooltip" title="Ventas"><i class="fa fa-times"></i></a>
                                  <a href="javascript:window.print()" class="btn btn-ef btn-ef-1 btn-ef-1-default btn-ef-1a btn-rounded-20" data-toggle="tooltip" title="Imprimir (A4)"><i class="fa fa-print"></i></a>
                                  <a href="index.php?action=print_venta_escpos&id=<?php echo $venta->id; ?>" class="btn btn-ef btn-ef-1 btn-ef-1-primary btn-ef-1a btn-rounded-20" data-toggle="tooltip" title="Imprimir en térmica (XP-80C)"><i class="fa fa-file-text-o"></i></a>
                                </span>
                            </div>

                            <div role="tabpanel">
                                <div class="tab-content">
                                    <div role="tabpanel" class="tab-pane active" id="details">
<?php 
    $configuracion = ConfiguracionData::getAllConfiguracion(); 
    if($configuracion){ 
      $nombre=$configuracion->nombre;
      $direccion=$configuracion->direccion;
      $telefono=$configuracion->telefono;
      $rnc=$configuracion->rnc;
    }else{
      $nombre=''; $direccion=''; $telefono=''; $rnc='';
    }
?>
                                        <div class="row">
                                            <div class="col-md-12">
                                                <section class="tile time-simple">
                                                    <div class="tile-body">
                                                        <div class="row">
                                                            <div class="col-md-8 b-r">
                                                                <p class="text-uppercase text-strong mb-10 custom-font">Empresa</p>
                                                                <ul class="list-unstyled text-default lt mb-20">
                                                                    <li><?php echo $nombre; ?></li>
                                                                    <li><?php echo $rnc; ?></li>
                                                                </ul>
                                                            </div>
                                                            <div class="col-md-4 b-r">
                                                                <p class="text-uppercase text-strong mb-10 custom-font">Datos</p>
                                                                <ul class="list-unstyled text-default lt mb-20">
                                                                    <li><?php echo $direccion; ?></li>
                                                                    <li><?php echo $telefono; ?></li>
                                                                    <li>Fecha: <?php echo isset($venta->fecha_creada)? $venta->fecha_creada : date('Y-m-d H:i:s'); ?></li>
                                                                </ul>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <p class="text-uppercase text-strong mb-10 custom-font">Cliente</p>
                                                                <ul class="list-unstyled text-default lt mb-20">
<?php $cli = (isset($venta->id_proveedor) && $venta->id_proveedor) ? $venta->getProveedor() : null; ?>
                                                                    <li><strong class="inline-block w-xs">Nombre:</strong> <?php echo $cli ? $cli->nombre : 'Consumidor final'; ?></li>
                                                                    <li><strong class="inline-block w-xs">Documento:</strong> <?php echo $cli ? $cli->documento : ''; ?></li>
                                                                    <li><strong class="inline-block w-xs">Dirección:</strong> <?php echo $cli ? $cli->direccion : ''; ?></li>
                                                                </ul>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </section>

                                                <section class="tile tile-simple">
                                                    <div class="tile-body p-0">
                                                        <div class="table-responsive">
                                                            <table class="table table-hover table-striped">
                                                                <thead>
                                                                <tr>
                                                                    <th>CANT.</th>
                                                                    <th>DESCRIPCIÓN</th>
                                                                    <th>P. UNITARIO</th>
                                                                    <th>IMPORTE</th>
                                                                </tr>
                                                                </thead>
                                                                <tbody>
<?php $items = ProcesoVentaData::getByAllCompra($venta->id); $suma=0; if($items){ foreach($items as $it){ $sub = $it->cantidad * $it->precio; $suma += $sub; ?>
                                                                    <tr>
                                                                        <td><?php echo $it->cantidad; ?></td>
                                                                        <td><?php $prod=$it->getProducto(); echo $prod? $prod->nombre : ('Producto #'.$it->id_producto); ?></td>
                                                                        <td>S/ <?php echo number_format($it->precio,2,'.',','); ?></td>
                                                                        <td><b>S/ <?php echo number_format($sub,2,'.',','); ?></b></td>
                                                                    </tr>
<?php } } ?>
                                                                </tbody>
                                                            </table>
                                                        </div>
                                                    </div>
                                                </section>

                                                <section class="tile tile-simple bg-tr-black lter">
                                                    <div class="tile-body">
<?php $final = isset($venta->total) ? floatval($venta->total) : $suma; $subtotal=$final/1.18; $igv=$final-$subtotal; ?>
                                                        <ul class="list-unstyled">
                                                            <li class="ng-binding"><strong class="inline-block w-sm mb-5">Subtotal:</strong> S/ <?php echo number_format($subtotal,2,'.',','); ?></li>
                                                            <li class="ng-binding"><strong class="inline-block w-sm mb-5">IGV:</strong> S/ <?php echo number_format($igv,2,'.',','); ?></li>
                                                            <li class="ng-binding"><strong class="inline-block w-sm mb-5">Total:</strong> S/ <?php echo number_format($final,2,'.',','); ?></li>
                                                        </ul>
                                                    </div>
                                                </section>

                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
<?php } ?>
