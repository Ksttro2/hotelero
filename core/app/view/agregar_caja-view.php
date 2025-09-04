<?php

if(count($_POST)>0){
    // Validar sesión de usuario
    if(!isset($_SESSION["user_id"])){
        print "<script>if(window.Swal){Swal.fire({icon:'error',title:'Sesión no válida',text:'Debe iniciar sesión para abrir caja.'}).then(()=>{window.location='index.php';});}else{alert('Sesión no válida'); window.location='index.php';}</script>";
        return;
    }

    $caja = new CajaData();
    $caja->fecha_apertura = $_POST["fecha_apertura"];
    $caja->monto_apertura = $_POST["monto_apertura"];
    $caja->id_usuario = $_SESSION["user_id"];

    $res = $caja->add();

    if($res && $res[0]){
        print "<script>if(window.Swal){Swal.fire({icon:'success',title:'Apertura registrada',text:'La caja se abrió correctamente.'}).then(()=>{window.location='index.php?view=apertura_caja';});}else{alert('Caja abierta correctamente'); window.location='index.php?view=apertura_caja';}</script>";
    }else{
        // Intentar obtener mensaje de error de MySQL
        $conn = Database::getCon();
        $msg = isset($conn->error) ? addslashes($conn->error) : 'Error desconocido al guardar.';
        print "<script>if(window.Swal){Swal.fire({icon:'error',title:'Error al abrir caja',text:'$msg'}).then(()=>{window.history.back();});}else{alert('Error al abrir caja: $msg'); window.history.back();}</script>";
    }
}

?>
