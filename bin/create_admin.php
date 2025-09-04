<?php
// Simple script to create or update the admin user in the 'hotel' database.
// Uses the app's Database connection settings.

require_once __DIR__ . '/../core/controller/Database.php';

$db = new Database();
$con = $db->connect();

if (!$con || ($con instanceof mysqli && $con->connect_error)) {
    $err = ($con instanceof mysqli) ? $con->connect_error : 'Unknown connection error';
    fwrite(STDERR, "DB connection error: $err\n");
    exit(1);
}

$username = 'admin';
$email = 'admin@example.com';
$password_plain = 'admin';
$password = sha1(md5($password_plain)); // App checks sha1(md5($_POST['password']))

$exists = $con->query("SELECT id FROM `user` WHERE username='" . $con->real_escape_string($username) . "' LIMIT 1");
if ($exists && $exists->num_rows > 0) {
    $sql = sprintf(
        "UPDATE `user` SET password='%s', is_admin=1, is_active=1 WHERE username='%s'",
        $con->real_escape_string($password),
        $con->real_escape_string($username)
    );
    if ($con->query($sql)) {
        echo "Updated existing admin user (hashed password)\n";
        exit(0);
    } else {
        fwrite(STDERR, "Update error: " . $con->error . "\n");
        exit(2);
    }
} else {
    $now = date('Y-m-d H:i:s');
    $sql = sprintf(
        "INSERT INTO `user` (name, lastname, username, email, is_admin, password, created_at, is_active, pago) VALUES ('Admin','', '%s','%s', 1, '%s', '%s', 1, 0)",
        $con->real_escape_string($username),
        $con->real_escape_string($email),
        $con->real_escape_string($password),
        $con->real_escape_string($now)
    );
    if ($con->query($sql)) {
        echo "Inserted admin user (hashed password)\n";
        exit(0);
    } else {
        fwrite(STDERR, "Insert error: " . $con->error . "\n");
        exit(3);
    }
}
