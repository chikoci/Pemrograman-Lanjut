<?php
class Auth {

    public function __construct() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    // =============================
    // LOGIN
    // =============================
    public function login() {
        // Jika sudah login, langsung arahkan ke halaman utama
        if (isset($_SESSION['user'])) {
            header("Location: index.php?action=index");
            exit;
        }

        $error = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = trim($_POST['username'] ?? '');
            $password = trim($_POST['password'] ?? '');

            // 🔒 Login statis — tidak pakai database
            $valid_users = [
                'admin' => 'admin123',
                'chiko' => '12345'
            ];

            if (isset($valid_users[$username]) && $valid_users[$username] === $password) {
                $_SESSION['user'] = $username;
                header("Location: index.php?action=index");
                exit;
            } else {
                $error = "⚠️ Username atau password salah!";
            }
        }

        require_once __DIR__ . '/../views/courses/login.php';
    }

    // =============================
    // LOGOUT
    // =============================
    public function logout() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        session_destroy();
        header("Location: index.php?action=login");
        exit;
    }
}
