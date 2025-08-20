
<body id="minovate" class="appWrapper sidebar-sm-forced">
<?php 
     date_default_timezone_set('America/Lima');
     $hoy = date("Y-m-d");
     $hora = date("H:i:s");
                    
?>

 <!-- row --> 
<div class="row">
  <!-- col -->
  <div class="col-md-12">
    <section class="tile">
      <div class="tile-header dvd dvd-btm">  
        <h1 class="custom-font"><a onclick="javascript:print()"><strong>Imprimir</strong> </a></h1>
         <td  style="width: 10%; text-align: center"> <img style="width: 10%;" src="img/logo.jpg" alt="Residencial Biondi"><br /></td>
      </div>
      <style type="text/css">
  table.dataTable thead .sorting:after {
    opacity: 0.0;
    content: "\e150";
}

table.dataTable thead .sorting:after, table.dataTable thead .sorting_asc:after, table.dataTable thead .sorting_desc:after {
    opacity: 0.0;
}
</style>


<body id="minovate" class="appWrapper sidebar-sm-forced">
<div class="row">
<section class="content-header">
    <ol class="breadcrumb">
      <li><a href="index.php?view=reserva"><i class="fa fa-home"></i> Inicio</a></li>
      <li><a href="#">Reporte de Estado de la habitación</a></li>
 
    </ol>
</section> 
</div> 
<style type="text/css">
  
  .hh:hover{
    background-color: white;
  }
  .small-box-footer {
    position: relative;
    text-align: center;
    padding: 0px 0;
    color: #fff;
    color: rgba(255,255,255,0.8);
    display: block;
    z-index: 10;
    background: rgba(0,0,0,0.1);
    text-decoration: none;
}
.nav-tabs-custom>.nav-tabs>li>a {
    color: #3c8dbc;
    font-weight: bold;
    border-radius: 0 !important;
}
.nav-tabs-custom>.nav-tabs>li.active {
    border-top-color: #00a65a;
}
.h5, h5 {
    margin-top: 0px;
    margin-bottom: 0px;
}
</style>


      <!-- tile body -->
      <div class="tile-body">
        

               

              <?php $habitaciones = HabitacionData::getAll();
                if(count($habitaciones)>0){
                  // si hay usuarios
                  ?>
                  <table  class="table table-custom" style="font-size: 11px;" border="1px">

                  <thead style="color: white; background-color: #827e7e;">
                        <th>Nº</th> 
                        <th>NOMBRE</th>
                        <th>CATEGORÍA</th>
                        <th>ESTADO</th>
                  </thead>
                   <?php foreach($habitaciones as $habitacion):?>
                      <tr>
                        <td><?php echo $habitacion->id; ?></td>
                        <td><?php echo $habitacion->nombre; ?></td>
                        <td><?php echo $habitacion->getCategoria()->nombre; ?></td>
                        <td>
                          <?php if($habitacion->estado=='1' ){ ?>
                          DISPONIBLE
                          <?php }else if($habitacion->estado=='2' ){?>
                            OCUPADO
                          <?php }else if($habitacion->estado=='3' ){?>
                           LIMPIEZA
                          <?php }else if($habitacion->estado=='4' ){?>
                           MANTENIMIENTO
                          <?php } ?>
                        </td>
                        
                      </tr> 


                    <?php endforeach; ?>
                      
                  </table>

               <?php }else{ 
            echo"<h4 class='alert alert-success'>NO HAY REGISTRO</h4>";

                };
                ?>

           </div>    


</section>

</div>
</div>

     

       


       <script src="assets/js/vendor/jquery/jquery-1.11.2.min.js"></script>
        
        <script src="assets/js/vendor/footable/footable.all.min.js"></script>
      
        
 <script>
            $(window).load(function(){

                $('.footable').footable();

            });
</script>