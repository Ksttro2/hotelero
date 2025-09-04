 <?php

if(array($_POST)>0){
    // Validar sesión de usuario
    if(!isset($_SESSION["user_id"])){
        print "<script>if(window.Swal){Swal.fire({icon:'error',title:'Sesión no válida',text:'Debe iniciar sesión.'}).then(()=>{window.location='index.php';});}else{alert('Sesión no válida'); window.location='index.php';}</script>";
        return;
    }

    $caja = CajaData::getById($_POST["id_caja"]); 
    if(!$caja){
        print "<script>if(window.Swal){Swal.fire({icon:'error',title:'Caja no encontrada',text:'No se pudo cargar la caja a cerrar.'}).then(()=>{window.location='index.php?view=cierre_caja';});}else{alert('Caja no encontrada'); window.location='index.php?view=cierre_caja';}</script>";
        return;
    }
    $caja->fecha_cierre = $_POST["fecha_cierre"];
    $caja->monto_cierre = $_POST["monto_cierre"];
    $caja->estado = 0;
    $res = $caja->cerrarcaja();

    // cerrarcaja() no retorna resultado; verificamos error en conexión
    $conn = Database::getCon();
    if(isset($conn->error) && $conn->error){
        $msg = addslashes($conn->error);
        print "<script>if(window.Swal){Swal.fire({icon:'error',title:'Error al cerrar caja',text:'$msg'}).then(()=>{window.history.back();});}else{alert('Error al cerrar caja: $msg'); window.history.back();}</script>";
    }else{
        print "<script>if(window.Swal){Swal.fire({icon:'success',title:'Caja cerrada',text:'El cierre de caja se registró correctamente.'}).then(()=>{window.location='index.php?view=cierre_caja';});}else{alert('Caja cerrada correctamente'); window.location='index.php?view=cierre_caja';}</script>";
    }
}
?> 
