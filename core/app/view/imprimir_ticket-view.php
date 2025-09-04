
 <?php $operacion = ProcesoData::getById($_GET['id']);
     if(array($operacion)>0){
 ?>
            <!-- ====================================================
            ================= CONTENT ===============================
            ===================================================== -->
            <section id="content">

                <div class="page page-shop-single-order">

                    <div class="pageheader">

                        <h2>TICKET <span>Generar e imprimir</span></h2>

                        <div class="page-bar">

                            <ul class="page-breadcrumb">
                                <li>
                                    <a href="index.php?view=reserva"><i class="fa fa-home"></i> Inicio</a>
                                </li>
                                <li>
                                    <a href="#">Check out</a>
                                </li>
                                <li>
                                    <a href="">Ticket</a>
                                </li>
                            </ul>
                            
                        </div>

                    </div>

                    <div class="pagecontent">
                     <td  style="width: 20%; text-align: center"> <img style="width: 10%;" src="img/Logo.jpg" alt="Residencial Biondi"><br /></td>
                    <div class="add-nav">
                        <br>
                        <br>
                            <div class="nav-heading">
                                <h3>TICKET NRO : <strong class="text-greensea">#0000<?php echo $operacion->id; ?></strong></h3>
                                <span class="controls pull-right">
                                  <a href="index.php?view=recepcion" class="btn btn-ef btn-ef-1 btn-ef-1-default btn-ef-1a btn-rounded-20 mr-5" data-toggle="tooltip" title="RecepciÃ³n"><i class="fa fa-times"></i></a>
                                  <!--
                                  <a href="javascript:;" class="btn btn-ef btn-ef-1 btn-ef-1-default btn-ef-1a btn-rounded-20 mr-5" data-toggle="tooltip" title="Send"><i class="fa fa-envelope"></i></a>
                                  -->
                                  <a href="javascript:window.print()" class="btn btn-ef btn-ef-1 btn-ef-1-default btn-ef-1a btn-rounded-20" data-toggle="tooltip" title="Imprimir (A4)"><i class="fa fa-print"></i></a>
                                  <a href="index.php?action=print_ticket_escpos&id=<?php echo $operacion->id; ?>" class="btn btn-ef btn-ef-1 btn-ef-1-primary btn-ef-1a btn-rounded-20" data-toggle="tooltip" title="Imprimir en tÃ©rmica (XP-80C)"><i class="fa fa-file-text-o"></i></a>
                                </span>
                            </div>

                            <div role="tabpanel">

                              
                                <?php 
                        $configuracion = ConfiguracionData::getAllConfiguracion(); 
                        if(array($configuracion)>0){ 
                          $nombre=$configuracion->nombre;
                          $direccion=$configuracion->direccion;
                          $estado=$configuracion->estado;
                          $telefono=$configuracion->telefono;
                          $fax=$configuracion->fax;
                          $rnc=$configuracion->rnc;
                          $registro_empresarial=$configuracion->registro_empresarial;
                          $ciudad=$configuracion->ciudad;

                          $id=$configuracion->id; ?>
                         
                         

                        <?php }else{
                          $nombre='';
                          $direccion='';
                          $estado='';
                          $telefono='';
                          $fax='';
                          $rnc='';
                          $registro_empresarial='';
                          $ciudad='';
                          $id=0; ?>
                           
                        <?php }
                        ?> 
                                <div class="tab-content">
                                    <!-- tab in tabs -->
                                    <div role="tabpanel" class="tab-pane active" id="details">



                                        <!-- row -->
                                        <div class="row">
                                            <!-- col -->
                                            <div class="col-md-12">

                                             
                                                <!-- tile -->
                                                <section class="tile time-simple">


                                                    <!-- tile body -->
                                                    <div class="tile-body">


                                                        <!-- row -->
                                                        <div class="row">

                                                            <!-- col -->
                                                            <div class="col-md-9">
                                                                <p class="text-default lt">Creado: <?php echo $operacion->fecha_salida; ?></p>
                                                                
                                                            </div>
                                                            <!-- /col -->

                                                            <!-- col -->
                                                            <div class="col-md-3">
                                                                
                                                            </div>
                                                            <!-- /col -->

                                                        </div>
                                                        <!-- /row -->

                                                        <!-- row -->
                                                        <div class="row b-t pt-20">

                                                             <!-- col -->
                                                            <div class="col-md-3 b-r">
                                                                <p class="text-uppercase text-strong mb-10 custom-font">DETALLES</p>
                                                                <ul class="list-unstyled text-default lt mb-20">
                                                                    
                                                                    <li><b>TICKET NRO: #0000<?php echo $operacion->id; ?></b> </li>
                                                                    <li><?php echo $nombre; ?></li>
                                                                    <li><?php echo $rnc; ?></li>
                                                                </ul>
                                                            </div>
                                                            <!-- /col -->

                                                            <!-- col -->
                                                            <div class="col-md-4 b-r">
                                                                <p class="text-uppercase text-strong mb-10 custom-font">
                                                                    DATOS DE LA EMPRESA
                                                                   
                                                                </p>

                                                                
                                                                    <ul class="list-unstyled text-default lt mb-20">
                                                                        <li><?php echo $direccion; ?> </li>
                                                                        
                                                                        <li><?php echo $telefono; ?></li>
                                                                    </ul>
                                                                
                                                              

                                                            </div>
                                                            <!-- /col -->

                                                            <!-- col -->
                                                            <div class="col-md-5">
                                                                <p class="text-uppercase text-strong mb-10 custom-font">Cliente</p>
                                                               <ul class="list-unstyled text-default lt mb-20">
                                                                    <li><strong class="inline-block w-xs">Nombre:</strong> <?php echo $operacion->getCliente()->nombre; ?></li>
                                                                    <li><strong class="inline-block w-xs">Documento:</strong>  <?php echo $operacion->getCliente()->documento; ?></li>
                                                                    <li><strong class="inline-block w-xs">DirecciÃ³n:</strong>  <?php echo $operacion->getCliente()->direccion; ?></li>
                                                                   
                                                                </ul>
                                                            </div>
                                                            <!-- /col -->

                                                        </div>
                                                        <!-- /row -->


                                                    </div>
                                                    <!-- /tile body -->

                                                </section>
                                                <!-- /tile -->


                                                <!-- tile -->
                                                <section class="tile tile-simple">

                                                    <!-- tile body --> 
                                                    <div class="tile-body p-0">

                                                        <div class="table-responsive">
                                                            <table class="table table-hover table-striped">
                                                                <thead>
                                                                <tr>
                                                                    <th>CANT.</th>
                                                                    <th>DESCRIPCIÃ“N</th>
                                                                    <th>P. UNITARIO</th>
                                                                    <th>IMPORTE</th>
                                                                    
                                                                </tr>
                                                                </thead>
                                                                <tbody>
                                                                <tr>
                                                                    <td><a href="javascript:;"><?php echo $operacion->cant_noche; ?></a></td>
                                                                    <td><?php echo 'Alojamiento de la habitaciÃ³n '.$operacion->getHabitacion()->nombre; ?></td>
                                                                    <td>S/  <?php echo number_format($operacion->precio,2,'.',','); ?></td>
                                                                    <?php $abono = isset($operacion->dinero_dejado) ? floatval($operacion->dinero_dejado) : 0; $aloj_bruto = ($operacion->precio*$operacion->cant_noche); $aloj_neto = ($operacion->pagado=='1') ? 0 : max(0, $aloj_bruto - $abono); ?>
                                                                    <td class="ng-binding"><b>S/  <?php echo number_format($aloj_neto,2,'.',','); ?> </b></td>
                                                                    
                                                                </tr>


                                                            <?php $total=0;?>
                                                            <?php $productos = ProcesoVentaData::getByAll($operacion->id);
                                                                  if(count($productos)>0){ ?>
                                                               
                                                               <?php foreach($productos as $producto):?>
                                                                <?php if($producto->fecha_creada==NULL){ ?>
                                                                <tr>
                                                                  <td ><?php echo $producto->cantidad; ?></td>
                                                                  <td><?php echo $producto->getProducto()->nombre; ?></td>
                                                                  <td>S/ <?php echo number_format($producto->precio,2,'.',','); ?></td>
                                                                  <?php $sub_total=$producto->precio*$producto->cantidad; ?>
                                                                  <td><b>S/  <?php echo number_format($sub_total,2,'.',','); ?></b></td>
                                                                </tr>
                                                              <?php $total=$sub_total+$total; ?>
                                                              <?php } ?>
                                                                <?php endforeach; ?>
                                                        

                                                           <?php }else{ 
                                                       

                                                            };
                                                            ?>
                                                                
                                                                </tbody>
                                                            </table>
                                                        </div>

                                                    </div>
                                                    <!-- /tile body -->

                                                </section>
                                                <!-- /tile -->


                                            </div>
                                            <!-- /col -->
                                        </div>
                                        <!-- /row -->

                                        <!-- row -->
                                        <div class="row">
                                            <!-- col -->
                                            <div class="col-md-3 col-md-offset-9 price-total">

                                                <!-- tile -->
                                                <section class="tile tile-simple bg-tr-black lter">

                                                    <!-- tile body -->
                                                    <div class="tile-body">

                                                        <ul class="list-unstyled">
                                                          <?php $final= $total + (isset($aloj_neto)? $aloj_neto : (($operacion->precio*$operacion->cant_noche)));?>
                                                            <li class="ng-binding"><strong class="inline-block w-sm mb-5">Subtotal:</strong> S/  <?php echo number_format(($final/1.18),2,'.',','); ?> </li>
                                                            <li class="ng-binding"><strong class="inline-block w-sm mb-5">IVA:</strong>  S/  <?php echo number_format($final-($final/1.18),2,'.',','); ?></li>
                                                            <li class="ng-binding"><strong class="inline-block w-sm mb-5"> Total:</strong>  S/  <?php echo number_format($final,2,'.',','); ?></li>
                                                           
                                                        </ul>


                                                    </div>
                                                    <!-- /tile body -->

                                                </section>
                                                <!-- /tile -->

                                            </div>
                                            <!-- /col -->
                                        </div>
                                        <!-- /row -->



                                    </div>

                                   

                              
                              

                               
                                </div>
                            </div>
                        </div>



                    </div>

                </div>
                
            </section>
            <!--/ CONTENT -->

  <?php }else{ 
           
                };
                ?>



