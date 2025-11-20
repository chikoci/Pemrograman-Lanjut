<?php

$host = '127.0.0.1';
$db_name = 'uts_jadwal';
$username = 'root';
$password = '';

try {
    $db = new PDO("mysql:host=$host;dbname=$db_name", $username, $password);
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    echo "Koneksi database gagal: " . $e->getMessage();
    die();
}

define('BASE_URL_ASSET', 'http://localhost/week6_Chiko Dhiva Pramana_10241017');

define('BASE_URL_ROUTE', 'http://localhost/week6_Chiko Dhiva Pramana_10241017/index.php?url=');
?>