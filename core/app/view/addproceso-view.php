<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
$session_id= session_id(); 
ini_set('date.timezone','America/Lima'); 

if(isset($_POST) && is_array($_POST) && count($_POST)>0){

  if(!isset($_SESSION["user_id"])){
    print "<script>if(window.Swal){Swal.fire({icon:'error',title:'Sesión no válida',text:'Debe iniciar sesión.'}).then(()=>{window.location='index.php';});}else{alert('Sesión no válida'); window.location='index.php';}</script>";
    return;
  }

  $cajas = CajaData::getAllAbierto();
  if(!$cajas){
    print "<script>if(window.Swal){Swal.fire({icon:'warning',title:'Caja cerrada',text:'Debe abrir caja para registrar ingresos.'}).then(()=>{window.location='index.php?view=apertura_caja';});}else{alert('Debe abrir caja para registrar ingresos'); window.location='index.php?view=apertura_caja';}</script>";
    return;
  }
  $id_caja = $cajas->id;
 

  
  // Si viene un cliente ya existente (tomar reserva), usarlo; de lo contrario crearlo
  $id_cliente_existente = isset($_POST['id_cliente']) && $_POST['id_cliente']!=='' ? intval($_POST['id_cliente']) : 0;
  if($id_cliente_existente>0){
      $s = [true, $id_cliente_existente];
  } else {
      $cliente = new PersonaData();
      $cliente->tipo_documento = $_POST["tipo_documento"];
      $cliente->documento = $_POST["documento"];
      $cliente->nombre = $_POST["nombre"]; 
      $cliente->giro = $_POST["giro"]; 

      $direccion="NULL";
        if($_POST["direccion"]!=""){ $direccion=$_POST["direccion"];}
      $cliente->direccion = $direccion;

      $nacionalidad="NULL";
        if($_POST["nacionalidad"]!=""){ $nacionalidad=$_POST["nacionalidad"];}
      $cliente->nacionalidad = $nacionalidad;

      $estado_civil="NULL";
        if($_POST["estado_civil"]!=""){ $estado_civil=$_POST["estado_civil"];}
      $cliente->estado_civil = $estado_civil;

      $ocupacion="NULL";
        if($_POST["ocupacion"]!=""){ $ocupacion=$_POST["ocupacion"];}
      $cliente->ocupacion = $ocupacion;

      $medio_transporte="NULL";
        if($_POST["medio_transporte"]!=""){ $medio_transporte=$_POST["medio_transporte"];}
      $cliente->medio_transporte = $medio_transporte;

      $destino="NULL";
        if($_POST["destino"]!=""){ $destino=$_POST["destino"];}
      $cliente->destino = $destino;

      $motivo="NULL";
        if($_POST["motivo"]!=""){ $motivo=$_POST["motivo"];}
      $cliente->motivo = $motivo;

      $cliente->tipo = 1; // 1 para cliente, 2 para proveedor, etc.

      $s = $cliente->add();
      if(!$s || !$s[0]){
        $msg = isset(Database::getCon()->error)? addslashes(Database::getCon()->error): 'Error desconocido al registrar cliente';
        print "<script>if(window.Swal){Swal.fire({icon:'error',title:'Error',text:'".$msg."'}).then(()=>{window.history.back();});}else{alert('".$msg."'); window.history.back();}</script>";
        return;
      }
  }

  $habitacion = HabitacionData::getById($_POST["id_habitacion"]);
  $habitacion->estado = 2;
  $habitacion->updateEstado();
 

  // Sanitizar y validar datos del proceso
  $id_habitacion = isset($_POST["id_habitacion"]) ? intval($_POST["id_habitacion"]) : 0;
  $id_tarifa = isset($_POST["id_tarifa"]) ? intval($_POST["id_tarifa"]) : 0;
  $precio = isset($_POST["precio"]) ? floatval($_POST["precio"]) : 0;
  $cant_noche = isset($_POST["cant_noche"]) ? intval($_POST["cant_noche"]) : 1;
  $cantidad = isset($_POST["cantidad"]) && $_POST["cantidad"]!=="" ? intval($_POST["cantidad"]) : 1;
  $pagado = (isset($_POST["pagado"]) && $_POST["pagado"]!=="") ? intval($_POST["pagado"]) : 0;
  $fecha_salida = trim($_POST["fecha_salida"]).' '.trim($_POST['hora_salida']);

  if($id_habitacion<=0 || $id_tarifa<=0 || $precio<=0){
    print "<script>if(window.Swal){Swal.fire({icon:'error',title:'Campos inválidos',text:'Seleccione tarifa y complete precio.'}).then(()=>{window.history.back();});}else{alert('Campos inválidos'); window.history.back();}</script>";
    return;
  }

  // Si viene una reserva, actualizarla; sino crear nuevo proceso
  $id_reserva = isset($_POST['id_reserva']) && $_POST['id_reserva']!=='' ? intval($_POST['id_reserva']) : 0;
  if($id_reserva>0){
      $proceso = ProcesoData::getById($id_reserva);
      $proceso->id = $id_reserva;
      $proceso->id_habitacion = $id_habitacion;
      $proceso->id_tarifa = $id_tarifa;
      $proceso->precio = $precio;
      $proceso->cant_noche = $cant_noche;
      $proceso->id_usuario = $_SESSION["user_id"];
      $proceso->cant_personas = $cantidad;
      $proceso->id_caja = $id_caja;
      $proceso->fecha_salida = $fecha_salida;
      $proceso->updateFromReserva();
      // Si al tomar la reserva se marca como pagado, reflejarlo para que en el checkout salga saldo 0
      if($pagado===1){
        $proceso->pagado = 1;
        $proceso->updatePagoCaja();
      }
      print "<script>if(window.Swal){Swal.fire({icon:'success',title:'Reserva tomada'}).then(()=>{window.location='index.php?view=recepcion';});}else{window.location='index.php?view=recepcion';}</script>";
      return;
  }

  $proceso = new ProcesoData();
  $proceso->id_habitacion = $id_habitacion;
  $proceso->id_tarifa = $id_tarifa;
  $proceso->id_cliente = $s[1];
  $proceso->precio = $precio;
  $proceso->cant_noche = $cant_noche;
  $proceso->dinero_dejado = isset($_POST['reserva_abono']) && $_POST['reserva_abono']!=='' ? floatval($_POST['reserva_abono']) : 0;
  $proceso->fecha_entrada = date('Y-m-j H:i:s');
  $proceso->fecha_salida = $fecha_salida;
  $proceso->id_usuario = $_SESSION["user_id"];
  $proceso->cant_personas = $cantidad;
  $proceso->id_caja = $id_caja;
  $proceso->cantidad = $cantidad;
  $proceso->pagado = $pagado;
  $proceso->fecha_creada = "NOW()";
  $f=$proceso->addIngreso();
  if(!$f || !$f[0]){
    $msg = isset(Database::getCon()->error)? addslashes(Database::getCon()->error): 'Error desconocido al registrar proceso';
    print "<script>if(window.Swal){Swal.fire({icon:'error',title:'Error',text:'".$msg."'}).then(()=>{window.history.back();});}else{alert('".$msg."'); window.history.back();}</script>";
    return;
  }


  $cliente_proceso = new ClienteProcesoData();
      $cliente_proceso->id_cliente=$s[1];
      $cliente_proceso->sesion=$session_id;
      $cliente_proceso->id_proceso=$f[1]; 
      $cliente_proceso->add(); 

  

print "<script>if(window.Swal){Swal.fire({icon:'success',title:'Ingreso registrado'}).then(()=>{window.location='index.php?view=recepcion';});}else{window.location='index.php?view=recepcion';}</script>";


}else{
    
    echo "<script>alert('NO SE AGREGÓ NINGÚN CLIENTE. FAVOR DE INGRESAR');</script>";
    print "<script>window.location='index.php?view=recepcion';</script>";

   
}
?>
