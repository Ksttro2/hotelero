<?php
// Ejecuta una migración para agregar la columna `observacion` a la tabla `proceso` si no existe.

date_default_timezone_set('America/Lima');

if(!Session::issetUID()){
    echo "<script>if(window.Swal){Swal.fire({icon:'error',title:'Sesión no válida',text:'Inicie sesión para continuar'}).then(()=>{window.location='index.php';});}else{alert('Inicie sesión');window.location='index.php';}</script>";
    return;
}

$u = UserData::getById(Session::getUID());
if(!$u || !$u->is_admin){
    echo "<script>if(window.Swal){Swal.fire({icon:'error',title:'Acceso restringido',text:'Solo administradores'}).then(()=>{window.location='index.php';});}else{alert('Acceso restringido');window.location='index.php';}</script>";
    return;
}

$conn = Database::getCon();
if(!$conn){
    echo "<script>if(window.Swal){Swal.fire({icon:'error',title:'Conexión fallida',text:'No se pudo conectar a la base de datos.'});}else{alert('No se pudo conectar a la base de datos');}</script>";
    return;
}

$exists = false;
$res = $conn->query("SHOW COLUMNS FROM proceso LIKE 'observacion'");
if($res){
    $exists = ($res->num_rows > 0);
}

if($exists){
    echo "<script>if(window.Swal){Swal.fire({icon:'info',title:'Sin cambios',text:'La columna observacion ya existe.'}).then(()=>{window.location='index.php?view=reserva';});}else{alert('La columna observacion ya existe');window.location='index.php?view=reserva';}</script>";
    return;
}

$sql = "ALTER TABLE proceso ADD COLUMN observacion VARCHAR(255) NULL AFTER fecha_creada";
if($conn->query($sql)){
    echo "<script>if(window.Swal){Swal.fire({icon:'success',title:'Migración aplicada',text:'Se agregó la columna observacion a proceso.'}).then(()=>{window.location='index.php?view=reserva';});}else{alert('Migración aplicada');window.location='index.php?view=reserva';}</script>";
}else{
    $msg = addslashes($conn->error);
    echo "<script>if(window.Swal){Swal.fire({icon:'error',title:'Error al migrar',text:'$msg'});}else{alert('Error al migrar: $msg');}</script>";
}

?>

