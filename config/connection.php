<?php
$host = "localhost";
$username = "root";
$password = "";
$database = "db_scoutware_it";
$port = 3306;

$localConfig = __DIR__ . "/local.php";
if (file_exists($localConfig)) {
    require $localConfig;
    if (isset($db_host)) {
        $host = $db_host;
    }
    if (isset($db_username)) {
        $username = $db_username;
    }
    if (isset($db_password)) {
        $password = $db_password;
    }
    if (isset($db_database)) {
        $database = $db_database;
    }
    if (isset($db_port)) {
        $port = (int) $db_port;
    }
}

$conn = mysqli_connect(
    $host,
    $username,
    $password,
    $database,
    $port
);

if (!$conn) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

mysqli_set_charset($conn, "utf8mb4");

?>
