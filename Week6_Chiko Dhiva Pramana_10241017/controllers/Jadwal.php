<?php

class Jadwal {
    protected $db;
    protected $jadwal_model;

    public function __construct($db) {
        $this->db = $db;
        $this->cekLogin();
        require_once 'models/Jadwal_model.php';
        $this->jadwal_model = new Jadwal_model($db);
    }

    protected function cekLogin() {
        if (!isset($_SESSION['user'])) {
            header('Location: ' . BASE_URL_ROUTE . 'Auth');
            exit;
        }
    }

    // Halaman utama (daftar jadwal)
    public function index() {
        $prodi_id = $_SESSION['user']['prodi_id'];
        $semester = (int)($_GET['semester'] ?? 3);
        $search = $_GET['q'] ?? '';
        $sort = $_GET['sort'] ?? 'hari_id';
        $page = (int)($_GET['page'] ?? 1);
        if ($page < 1) $page = 1;

        $total_results = $this->jadwal_model->countJadwal($prodi_id, $semester, $search);
        $total_pages = ceil($total_results / $this->jadwal_model->per_page);
        $jadwal = $this->jadwal_model->getJadwalByProdi($prodi_id, $semester, $search, $sort, $page);

        $data = [
            'jadwal' => $jadwal, 'semester' => $semester, 'search' => $search, 'sort' => $sort,
            'page' => $page, 'total_pages' => $total_pages, 'total_results' => $total_results
        ];

        require_once 'views/layout/header.php';
        require_once 'views/jadwal/index.php';
        require_once 'views/layout/footer.php';
    }

    // Menampilkan form tambah data
    public function create() {
        $prodi_id = $_SESSION['user']['prodi_id'];
        $data = $this->jadwal_model->getHelperData($prodi_id);
        $data['errors'] = $_SESSION['errors'] ?? [];
        unset($_SESSION['errors']);
        // Ambil input lama jika ada
        $data['old_input'] = $_SESSION['old_input'] ?? [];
        unset($_SESSION['old_input']);

        require_once 'views/layout/header.php';
        require_once 'views/jadwal/create.php';
        require_once 'views/layout/footer.php';
    }

    // Memproses form tambah data
    public function store() {
        if ($_SERVER['REQUEST_METHOD'] != 'POST') {
            header('Location: ' . BASE_URL_ROUTE . 'Jadwal/create'); exit;
        }
        $prodi_id = $_SESSION['user']['prodi_id'];
        $errors = [];
        if (empty($_POST['nama_matakuliah'])) $errors['nama_matakuliah'] = "Nama mata kuliah wajib diisi.";
        if (empty($_POST['dosen_id'])) $errors['dosen_id'] = "Dosen wajib diisi.";
        if (empty($_POST['hari_id'])) $errors['hari_id'] = "Hari wajib diisi.";
        if (empty($_POST['waktu_id'])) $errors['waktu_id'] = "Waktu wajib diisi.";
        if (empty($_POST['ruang_id'])) $errors['ruang_id'] = "Ruang wajib diisi.";
        if (empty($_POST['semester'])) $errors['semester'] = "Semester wajib diisi.";

        if (!empty($errors)) {
            $_SESSION['errors'] = $errors;
            $_SESSION['old_input'] = $_POST;
            header('Location: ' . BASE_URL_ROUTE . 'Jadwal/create'); exit;
        }

        $matakuliah_id = $this->jadwal_model->findOrCreateMatakuliah($_POST['nama_matakuliah'], $_POST['semester'], $prodi_id);
        $data = [
            'matakuliah_id' => $matakuliah_id, 'dosen_id' => $_POST['dosen_id'], 'hari_id' => $_POST['hari_id'],
            'waktu_id' => $_POST['waktu_id'], 'ruang_id' => $_POST['ruang_id'], 'semester' => $_POST['semester'],
            'prodi_id' => $prodi_id
        ];

        if ($this->jadwal_model->insertJadwal($data)) {
            // --- SET FLASH MESSAGE ---
            $_SESSION['success_message'] = "Jadwal baru berhasil ditambahkan!";
            header('Location: ' . BASE_URL_ROUTE . 'Jadwal&semester=' . $data['semester']);
        } else {
            $_SESSION['errors'] = ['db' => 'Gagal menyimpan ke database.'];
            $_SESSION['old_input'] = $_POST; // Simpan input lagi jika DB gagal
            header('Location: ' . BASE_URL_ROUTE . 'Jadwal/create');
        }
        exit;
    }

    // Menampilkan form edit data
    public function edit($id) {
        $prodi_id = $_SESSION['user']['prodi_id'];
        $data['jadwal'] = $this->jadwal_model->getJadwalById($id, $prodi_id);
        if (!$data['jadwal']) { header('Location: ' . BASE_URL_ROUTE . 'Jadwal'); exit; }
        $data_helper = $this->jadwal_model->getHelperData($prodi_id);
        $data = array_merge($data, $data_helper);
        $matakuliah = $this->jadwal_model->getMatakuliahNameById($data['jadwal']['matakuliah_id']);
        $data['nama_matakuliah'] = $matakuliah ? $matakuliah['nama_matakuliah'] : '';
        $data['errors'] = $_SESSION['errors'] ?? []; unset($_SESSION['errors']);

        require_once 'views/layout/header.php';
        require_once 'views/jadwal/edit.php';
        require_once 'views/layout/footer.php';
    }

    // Memproses form edit data
    public function update($id) {
        if ($_SERVER['REQUEST_METHOD'] != 'POST') {
            header('Location: ' . BASE_URL_ROUTE . 'Jadwal/edit/' . $id); exit;
        }
        $prodi_id = $_SESSION['user']['prodi_id'];
        $errors = [];
        if (empty($_POST['nama_matakuliah'])) $errors['nama_matakuliah'] = "Nama mata kuliah wajib diisi.";
        if (empty($_POST['dosen_id'])) $errors['dosen_id'] = "Dosen wajib diisi.";
        if (empty($_POST['semester'])) $errors['semester'] = "Semester wajib diisi.";
        // ... validasi lain ...

        if (!empty($errors)) {
            $_SESSION['errors'] = $errors;
            header('Location: ' . BASE_URL_ROUTE . 'Jadwal/edit/' . $id); exit;
        }

        $matakuliah_id = $this->jadwal_model->findOrCreateMatakuliah($_POST['nama_matakuliah'], $_POST['semester'], $prodi_id);
        $data = [
            'matakuliah_id' => $matakuliah_id, 'dosen_id' => $_POST['dosen_id'], 'hari_id' => $_POST['hari_id'],
            'waktu_id' => $_POST['waktu_id'], 'ruang_id' => $_POST['ruang_id'], 'semester' => $_POST['semester'],
            'prodi_id' => $prodi_id
        ];

        if ($this->jadwal_model->updateJadwal($id, $data)) {
            // --- SET FLASH MESSAGE ---
            $_SESSION['success_message'] = "Jadwal berhasil diperbarui!";
            header('Location: ' . BASE_URL_ROUTE . 'Jadwal&semester=' . $data['semester']);
        } else {
            $_SESSION['errors'] = ['db' => 'Gagal memperbarui database.'];
            header('Location: '. BASE_URL_ROUTE . 'Jadwal/edit/' . $id);
        }
        exit;
    }

    // Memproses Soft Delete (satu item)
    public function softDelete($id) {
        $prodi_id = $_SESSION['user']['prodi_id'];
        if($this->jadwal_model->softDelete($id, $prodi_id)) {
            // --- SET FLASH MESSAGE ---
            $_SESSION['success_message'] = "Jadwal berhasil dihapus (masuk Recycle Bin).";
        }
        $referer = $_SERVER['HTTP_REFERER'] ?? BASE_URL_ROUTE . 'Jadwal';
        header('Location: ' . $referer);
        exit;
    }

    // Memproses Soft Delete item yang DIPILIH
    public function softDeleteSelected() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['selected_ids']) && is_array($_POST['selected_ids'])) {
            $prodi_id = $_SESSION['user']['prodi_id'];
            $selected_ids = $_POST['selected_ids'];
            $sanitized_ids = array_filter($selected_ids, 'is_numeric');
            if (!empty($sanitized_ids)) {
               if($this->jadwal_model->softDeleteSelected($sanitized_ids, $prodi_id)) {
                   // --- SET FLASH MESSAGE ---
                   $_SESSION['success_message'] = count($sanitized_ids) . " jadwal berhasil dihapus (masuk Recycle Bin).";
               }
            }
        }
        $referer = $_SERVER['HTTP_REFERER'] ?? BASE_URL_ROUTE . 'Jadwal';
        header('Location: ' . $referer);
        exit;
    }

    // Menampilkan halaman Recycle Bin
    public function recycleBin() {
        $prodi_id = $_SESSION['user']['prodi_id'];
        $data['deleted_jadwal'] = $this->jadwal_model->getDeletedJadwal($prodi_id);
        require_once 'views/layout/header.php';
        require_once 'views/jadwal/recycle_bin.php';
        require_once 'views/layout/footer.php';
    }

    // Memproses Restore data (satu item)
    public function restore($id) {
        $prodi_id = $_SESSION['user']['prodi_id'];
        if($this->jadwal_model->restore($id, $prodi_id)) {
            // --- SET FLASH MESSAGE ---
            $_SESSION['success_message'] = "Jadwal berhasil dipulihkan.";
        }
        header('Location: ' . BASE_URL_ROUTE . 'Jadwal/recycleBin');
        exit;
    }

    // Memproses Restore SEMUA data
    public function restoreAll() {
        $prodi_id = $_SESSION['user']['prodi_id'];
        if($this->jadwal_model->restoreAll($prodi_id)) {
            // --- SET FLASH MESSAGE ---
            $_SESSION['success_message'] = "Semua jadwal berhasil dipulihkan.";
        }
        header('Location: ' . BASE_URL_ROUTE . 'Jadwal/recycleBin');
        exit;
    }

    // Memproses Hapus Permanen (satu item)
    public function deletePermanent($id) {
        $prodi_id = $_SESSION['user']['prodi_id'];
        if($this->jadwal_model->deletePermanent($id, $prodi_id)) {
            // --- SET FLASH MESSAGE ---
             $_SESSION['success_message'] = "Jadwal berhasil dihapus permanen.";
        }
        header('Location: ' . BASE_URL_ROUTE . 'Jadwal/recycleBin');
        exit;
    }

    // Memproses Hapus Permanen SEMUA item
    public function deleteAllPermanent() {
        $prodi_id = $_SESSION['user']['prodi_id'];
        if($this->jadwal_model->deleteAllPermanent($prodi_id)) {
            // --- SET FLASH MESSAGE ---
            $_SESSION['success_message'] = "Semua jadwal di Recycle Bin berhasil dihapus permanen.";
        }
        header('Location: ' . BASE_URL_ROUTE . 'Jadwal/recycleBin');
        exit;
    }

    // Memproses Hapus Permanen item yang DIPILIH
    public function deleteSelectedPermanent() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['selected_ids']) && is_array($_POST['selected_ids'])) {
            $prodi_id = $_SESSION['user']['prodi_id'];
            $selected_ids = $_POST['selected_ids'];
            $sanitized_ids = array_filter($selected_ids, 'is_numeric');
            if (!empty($sanitized_ids)) {
                if($this->jadwal_model->deleteSelectedPermanent($sanitized_ids, $prodi_id)) {
                    // --- SET FLASH MESSAGE ---
                    $_SESSION['success_message'] = count($sanitized_ids) . " jadwal berhasil dihapus permanen.";
                }
            }
        }
        header('Location: ' . BASE_URL_ROUTE . 'Jadwal/recycleBin');
        exit;
    }
} // Akhir Class Jadwal
?>