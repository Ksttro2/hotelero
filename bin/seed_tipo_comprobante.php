<?php
require_once __DIR__ . '/../core/controller/Database.php';
$db = new Database();
$con = $db->connect();
if (!$con || ($con instanceof mysqli && $con->connect_error)) {
    fwrite(STDERR, "DB connection error\n");
    exit(1);
}
$items = ['Boleta', 'Factura', 'Ticket'];
$now = date('Y-m-d H:i:s');
$ins=0;$sk=0;
foreach($items as $name){
    $e = $con->real_escape_string($name);
    $r = $con->query("SELECT id FROM tipo_comprobante WHERE nombre='${e}' LIMIT 1");
    if($r && $r->num_rows>0){ $sk++; continue; }
    if($con->query("INSERT INTO tipo_comprobante (nombre,estado) VALUES ('${e}',1)")){ $ins++; }
}
echo "Inserted: ${ins} Skipped: ${sk}\n";
exit(0);

