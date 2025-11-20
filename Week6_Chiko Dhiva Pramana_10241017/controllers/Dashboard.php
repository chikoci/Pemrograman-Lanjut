<?php

class Dashboard {
    protected $db;

    public function __construct($db) {
        $this->db = $db;
        $this->cekLogin();
    }

    // Fungsi untuk mengecek apakah user sudah login
    protected function cekLogin() {
        if (!isset($_SESSION['user'])) {
            header('Location: ' . BASE_URL_ROUTE . 'Auth');
            exit;
        }
    }

    public function index() {
        // Ambil data user dari session
        $namaUser = $_SESSION['user']['nama_lengkap'];

        // Muat tampilan header
        require_once 'views/layout/header.php';
        
        // Muat tampilan dashboard
        $data = ['nama' => $namaUser];
        require_once 'views/dashboard/index.php';

        // Muat tampilan footer
        require_once 'views/layout/footer.php';
    }
}
?>