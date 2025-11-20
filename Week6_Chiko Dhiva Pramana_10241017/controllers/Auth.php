<?php

class Auth {
    protected $db;
    protected $user_model;

    public function __construct($db) {
        $this->db = $db;
        require_once 'models/User_model.php';
        $this->user_model = new User_model($db);
    }

    // Menampilkan halaman login
    public function index() {
        if (isset($_SESSION['user'])) {
            header('Location: ' . BASE_URL_ROUTE . 'Dashboard');
            exit;
        }
        require_once 'views/auth/login.php';
    }

    // Memproses data login dari form
    public function loginProcess() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $nim = $_POST['nim'];
            $password = $_POST['password'];

            $user = $this->user_model->getUserByNim($nim);

            if ($user && password_verify($password, $user['password'])) {
                // Login sukses
                $_SESSION['user'] = [
                    'id' => $user['id'],
                    'nim' => $user['nim'],
                    'nama_lengkap' => $user['nama_lengkap'],
                    'prodi_id' => $user['prodi_id']
                ];
                header('Location: ' . BASE_URL_ROUTE . 'Dashboard'); // Arahkan ke dashboard
                exit;
            } else {
                // Login gagal
                $_SESSION['error'] = 'NIM atau password salah!';
                header('Location: ' . BASE_URL_ROUTE . 'Auth');
                exit;
            }
        }
    }

    // Proses Logout
    public function logout() {
        session_unset();
        session_destroy();
        header('Location: ' . BASE_URL_ROUTE . 'Auth');
        exit;
    }
}
?>