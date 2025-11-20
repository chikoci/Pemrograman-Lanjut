<?php
session_start();

// Panggil controller
require_once __DIR__ . '/../app/controllers/Auth.php';
require_once __DIR__ . '/../app/controllers/Course.php';

$auth = new Auth();
$controller = new Course();

$action = $_GET['action'] ?? (isset($_SESSION['user']) ? 'index' : 'login');
$id = $_GET['id'] ?? null;

// Routing
switch ($action) {
    // =============================
    // 🔹 AUTH CONTROLLER
    // =============================
    case 'login':
        $auth->login();
        break;

    case 'logout':
        $auth->logout();
        break;

    // =============================
    // 🔹 COURSE CONTROLLER
    // =============================
    case 'index':
        $controller->index();
        break;

    case 'create':
        $controller->create();
        break;

    case 'store':
        $controller->store();
        break;

    case 'edit':
        $controller->edit($id);
        break;

    // ✅ Tambahkan ini untuk menyimpan hasil update
    case 'update':
        $controller->update($id);
        break;

    case 'delete':
        $controller->delete($id);
        break;

    case 'deleteSelected':
        $controller->deleteSelected();
        break;

    // =============================
    // 🔹 LOGOUT CONFIRMATION PAGE
    // =============================
    case 'logoutConfirm':
        $controller = new Auth();
        require_once __DIR__ . '/../app/views/courses/logout_confirm.php';
        break;

    case 'doLogout':
        $controller = new Auth();
        $controller->logout();
        break;

    // =============================
    // 🔹 DEFAULT HANDLER
    // =============================
    default:
        echo "<h2 style='font-family:sans-serif;text-align:center;margin-top:50px;color:#ff3366;'>404 - Action Not Found 💔</h2>";
}
