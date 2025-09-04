<?php
require_once __DIR__ . '/../core/controller/Database.php';

$db = new Database();
$con = $db->connect();
if (!$con || ($con instanceof mysqli && $con->connect_error)) {
    fwrite(STDERR, "DB connection error: " . (($con instanceof mysqli) ? $con->connect_error : 'unknown') . "\n");
    exit(1);
}

$codigo = 'TEST-001';
$con->query("DELETE FROM producto WHERE codigo='".$con->real_escape_string($codigo)."'");
$sql = "INSERT INTO producto (codigo,nombre,marca,presentacion,descripcion,precio_compra,precio_venta,stock,id_proveedor,fecha_creada) VALUES ('${codigo}','Producto Test','Marca','UNI','Prueba',0,10,5,0,NOW())";
if (!$con->query($sql)) {
    fwrite(STDERR, "Insert error: " . $con->error . "\n");
    exit(2);
}
$res = $con->query("SELECT id,codigo,nombre FROM producto WHERE codigo='${codigo}' LIMIT 1");
if ($res && $row = $res->fetch_assoc()) {
    echo "OK id=".$row['id']." codigo=".$row['codigo']."\n";
    exit(0);
}
echo "Not found after insert\n";
exit(3);

