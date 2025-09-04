<?php

if(count($_POST)>0){

    if(!isset($_SESSION["user_id"])){
        print "<script>if(window.Swal){Swal.fire({icon:'error',title:'Sesión no válida',text:'Debe iniciar sesión.'}).then(()=>{window.location='index.php';});}else{alert('Sesión no válida'); window.location='index.php';}</script>";
        return;
    }

    $gasto = GastoData::getById($_POST["id_gasto"]);
    if(!$gasto){
        print "<script>if(window.Swal){Swal.fire({icon:'error',title:'Gasto no encontrado'}).then(()=>{window.location='index.php?view=egresos';});}else{alert('Gasto no encontrado'); window.location='index.php?view=egresos';}</script>";
        return;
    }

    $gasto->updateEstado();

    $conn = Database::getCon();
    if(isset($conn->error) && $conn->error){
        $msg = addslashes($conn->error);
        print "<script>if(window.Swal){Swal.fire({icon:'error',title:'Error al anular',text:'$msg'}).then(()=>{window.history.back();});}else{alert('Error al anular: $msg'); window.history.back();}</script>";
    }else{
        print "<script>if(window.Swal){Swal.fire({icon:'success',title:'Egreso anulado'}).then(()=>{window.location='index.php?view=egresos';});}else{alert('Egreso anulado'); window.location='index.php?view=egresos';}</script>";
    }
}

?>
