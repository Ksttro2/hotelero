<?php
date_default_timezone_set('America/Lima');
$hoy = date("Y-m-d"); 
$hora = date("H:i:s");

if(isset($_POST["tipo_documento"])){

    $persona = new PersonaData();
    $persona->tipo_documento = $_POST["tipo_documento"];
    $persona->documento = $_POST["documento"];
    $persona->nombre = $_POST["nombre"];
    $persona->direccion = $_POST["direccion"];
    $persona->nacionalidad = $_POST["nacionalidad"];
    $persona->estado_civil = $_POST["estado_civil"];
    $persona->ocupacion = $_POST["ocupacion"];
    $persona->medio_transporte = $_POST["medio_transporte"];
    $persona->destino = $_POST["destino"];
    $persona->motivo = $_POST["motivo"];
    $persona->giro = $_POST["giro"];
    $s = $persona->add();

    $proceso = new ProcesoData();
    $proceso->id_habitacion = isset($_POST["id_habitacion"]) ? intval($_POST["id_habitacion"]) : 0;
    $proceso->id_tarifa = isset($_POST["id_tarifa"]) ? intval($_POST["id_tarifa"]) : 0;
    $proceso->id_cliente = $s[1];
    $proceso->precio = isset($_POST["precio"]) ? floatval($_POST["precio"]) : 0;
    $proceso->cant_noche = isset($_POST["cant_noche"]) ? intval($_POST["cant_noche"]) : 1;
    $proceso->dinero_dejado = isset($_POST["dinero_dejado"]) ? floatval($_POST["dinero_dejado"]) : 0;
    $proceso->fecha_entrada = $hoy;
    $proceso->fecha_salida = $_POST["fecha_salida"];
    $proceso->id_usuario = $_SESSION["user_id"];
    $proceso->fecha_creada = "NOW()";
    $proceso->add();

    $habitacion = HabitacionData::getById($_POST["id_habitacion"]);
    $habitacion->estado = 2;
    $habitacion->updateEstado();

    Core::redir("./index.php?view=recepcion");
}
?>
