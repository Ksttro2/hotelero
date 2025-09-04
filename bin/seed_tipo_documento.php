<?php
// Seed default document types into 'tipo_documento' table if missing.
require_once __DIR__ . '/../core/controller/Database.php';

$db = new Database();
$con = $db->connect();
if (!$con || ($con instanceof mysqli && $con->connect_error)) {
    $err = ($con instanceof mysqli) ? $con->connect_error : 'Unknown connection error';
    fwrite(STDERR, "DB connection error: $err\n");
    exit(1);
}

$now = date('Y-m-d H:i:s');
$types = [
    'Cédula de ciudadanía',
    'Tarjeta de identidad',
    'Cédula de extranjería',
    'Pasaporte',
    'NIT',
    'Licencia de conducir',
    'Otro',
];

$inserted = 0; $skipped = 0;
foreach ($types as $name) {
    $nameEsc = $con->real_escape_string($name);
    $res = $con->query("SELECT id FROM tipo_documento WHERE nombre='${nameEsc}' LIMIT 1");
    if ($res && $res->num_rows > 0) { $skipped++; continue; }
    $sql = "INSERT INTO tipo_documento (nombre, fecha_creada) VALUES ('${nameEsc}', '${now}')";
    if ($con->query($sql)) { $inserted++; } else { fwrite(STDERR, "Insert error for '${name}': " . $con->error . "\n"); }
}

echo "Inserted: ${inserted}, Skipped (already present): ${skipped}\n";
exit(0);

