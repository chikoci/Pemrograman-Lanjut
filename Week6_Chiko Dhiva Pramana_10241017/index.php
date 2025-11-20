<?php
// Tampilkan error (penting untuk debugging)
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();
require_once 'config/koneksi.php';

// Default controller dan method
$controllerName = 'Auth';
$methodName = 'index';
$params = [];

// Parsing URL
$url = isset($_GET['url']) ? rtrim($_GET['url'], '/') : '';
$url = filter_var($url, FILTER_SANITIZE_URL);
$urlParts = explode('/', $url);

// 1. Menentukan Controller
if (!empty($urlParts[0])) {
    $controllerName = ucfirst($urlParts[0]); // cth: Jadwal
}
$controllerFile = 'controllers/' . $controllerName . '.php';

if (file_exists($controllerFile)) {
    require_once $controllerFile;
    // Cek apakah class ada
    if (class_exists($controllerName)) {
        $controller = new $controllerName($db);
    } else {
        die("Class $controllerName tidak ditemukan.");
    }
} else {
    // Jika file controller tidak ada, tampilkan 404 (sederhana)
    die("Controller $controllerName tidak ditemukan.");
}

// 2. Menentukan Method
if (isset($urlParts[1])) {
    if (method_exists($controller, $urlParts[1])) {
        $methodName = $urlParts[1]; // cth: create
        unset($urlParts[0]); // Hapus controller dari array
        unset($urlParts[1]); // Hapus method dari array
    }
} else {
    unset($urlParts[0]); // Hapus controller dari array
}

// 3. Menentukan Params
$params = $urlParts ? array_values($urlParts) : [];

// Panggil controller, method, dengan params
call_user_func_array([$controller, $methodName], $params);
?>