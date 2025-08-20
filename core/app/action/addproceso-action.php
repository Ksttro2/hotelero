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
    $persona->add();

    $proceso = new ProcesoData();
    $proceso->id_habitacion = $_POST["id_habitacion"];
    $proceso->id_tarifa = $_POST["id_tarifa"];
    $proceso->id_cliente = $persona->getLastId()->id;
    $proceso->precio = $_POST["precio"];
    $proceso->cant_noche = $_POST["cant_noche"];
    $proceso->dinero_dejado = $_POST["dinero_dejado"];
    $proceso->fecha_entrada = $hoy;
    $proceso->fecha_salida = $_POST["fecha_salida"];
    $proceso->id_usuario = $_SESSION["user_id"];
    $proceso->add();

    $habitacion = HabitacionData::getById($_POST["id_habitacion"]);
    $habitacion->estado = 2;
    $habitacion->updateEstado();

    Core::redir("./index.php?view=recepcion");
}
?>