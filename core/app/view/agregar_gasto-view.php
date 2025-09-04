<?php

if(count($_POST)>0){

    if(!isset($_SESSION["user_id"])){
        print "<script>if(window.Swal){Swal.fire({icon:'error',title:'Sesión no válida',text:'Debe iniciar sesión.'}).then(()=>{window.location='index.php';});}else{alert('Sesión no válida'); window.location='index.php';}</script>";
        return;
    }

    $cajas = CajaData::getAllAbierto(); 
    if(!$cajas){
        print "<script>if(window.Swal){Swal.fire({icon:'warning',title:'Caja cerrada',text:'Debe abrir caja para registrar egresos.'}).then(()=>{window.location='index.php?view=apertura_caja';});}else{alert('Debe abrir caja para registrar egresos'); window.location='index.php?view=apertura_caja';}</script>";
        return;
    }
    $id_caja=$cajas->id;

    $gasto = new GastoData();
    $gasto->descripcion = $_POST["descripcion"];
    $gasto->precio = $_POST["precio"];
    $gasto->id_usuario = $_SESSION["user_id"];
    $gasto->fecha = $_POST["fecha"];
    $gasto->hora = $_POST["hora"];
    $gasto->id_caja = $id_caja;
    $s=$gasto->add(); 

    if($s && $s[0]){
        $id = $s[1];
        print "<script>if(window.Swal){Swal.fire({icon:'success',title:'Egreso registrado',text:'Se registró el egreso correctamente.'}).then(()=>{window.location='index.php?view=imprimir_gasto&id=$id';});}else{alert('Egreso registrado'); window.location='index.php?view=imprimir_gasto&id=$id';}</script>";
    }else{
        $conn = Database::getCon();
        $msg = isset($conn->error) ? addslashes($conn->error) : 'Error desconocido al guardar.';
        print "<script>if(window.Swal){Swal.fire({icon:'error',title:'Error al registrar egreso',text:'$msg'}).then(()=>{window.history.back();});}else{alert('Error al registrar egreso: $msg'); window.history.back();}</script>";
    }
}

?>
