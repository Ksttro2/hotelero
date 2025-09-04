<?php

if(isset($_GET["id"])){
    $id_habitacion = intval($_GET["id"]);

    // Marcar habitación como disponible
    $habitacion = HabitacionData::getById($id_habitacion);
    if($habitacion){
        $habitacion->estado = 1;
        $habitacion->updateEstado();
    }

    // Si hay un proceso activo (estado=0) para esta habitación, marcarlo cerrado
    $proceso = ProcesoData::getByRecepcion($id_habitacion);
    if($proceso){
        $proceso->estado = 1;
        $proceso->updateEstado();
    }

    // Feedback y redirección
    echo "<script>if(window.Swal){Swal.fire({icon:'success',title:'Habitación liberada'}).then(()=>{window.location='index.php?view=recepcion';});}else{window.location='index.php?view=recepcion';}</script>";
    exit;
}

// Si no hay id, volver
echo "<script>if(window.Swal){Swal.fire({icon:'error',title:'Solicitud inválida'}).then(()=>{window.location='index.php?view=recepcion';});}else{window.location='index.php?view=recepcion';}</script>";

?>

