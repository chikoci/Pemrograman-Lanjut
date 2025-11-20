<?php

class Jadwal_model {
    protected $db;
    public $per_page = 10; // Jumlah item per halaman

    public function __construct($db) {
        $this->db = $db;
    }

    public function countJadwal($prodi_id, $semester, $search) {
        $sql = "SELECT COUNT(j.id)
                FROM jadwal j
                JOIN mata_kuliah mk ON j.matakuliah_id = mk.id
                JOIN dosen d ON j.dosen_id = d.id
                JOIN ruang r ON j.ruang_id = r.id
                WHERE 
                    j.prodi_id = :prodi_id 
                    AND j.semester = :semester
                    AND j.deleted_at IS NULL";
        
        if (!empty($search)) {
            $sql .= " AND (mk.nama_matakuliah LIKE :search 
                         OR d.nama_dosen LIKE :search 
                         OR r.nama_ruang LIKE :search)";
        }

        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':prodi_id', $prodi_id, PDO::PARAM_INT);
        $stmt->bindParam(':semester', $semester, PDO::PARAM_INT);

        if (!empty($search)) {
            $searchTerm = "%$search%";
            $stmt->bindParam(':search', $searchTerm, PDO::PARAM_STR);
        }

        $stmt->execute();
        return $stmt->fetchColumn();
    }
    
    public function getJadwalByProdi($prodi_id, $semester, $search, $sort, $page) {
        $offset = ($page - 1) * $this->per_page;
        $limit = $this->per_page;
        
        $sql = "SELECT 
                    j.id AS jadwal_id,
                    mk.nama_matakuliah,
                    d.nama_dosen,
                    h.nama_hari,
                    w.sesi,
                    w.waktu_mulai,
                    w.waktu_selesai,
                    r.nama_ruang,
                    j.semester
                FROM jadwal j
                JOIN mata_kuliah mk ON j.matakuliah_id = mk.id
                JOIN dosen d ON j.dosen_id = d.id
                JOIN hari h ON j.hari_id = h.id
                JOIN waktu w ON j.waktu_id = w.id
                JOIN ruang r ON j.ruang_id = r.id
                WHERE 
                    j.prodi_id = :prodi_id 
                    AND j.semester = :semester
                    AND j.deleted_at IS NULL";

        if (!empty($search)) {
            $sql .= " AND (mk.nama_matakuliah LIKE :search 
                         OR d.nama_dosen LIKE :search 
                         OR r.nama_ruang LIKE :search)";
        }
        
        $allowed_sort = ['hari_id', 'nama_matakuliah', 'nama_dosen', 'nama_ruang'];
        if (in_array($sort, $allowed_sort)) {
            if ($sort == 'hari_id') {
                $sql .= " ORDER BY h.id, w.waktu_mulai";
            } else {
                $sql .= " ORDER BY $sort ASC";
            }
        } else {
            $sql .= " ORDER BY h.id, w.waktu_mulai";
        }

        $sql .= " LIMIT :limit OFFSET :offset";

        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':prodi_id', $prodi_id, PDO::PARAM_INT);
        $stmt->bindParam(':semester', $semester, PDO::PARAM_INT);
        $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindParam(':offset', $offset, PDO::PARAM_INT);
        
        if (!empty($search)) {
            $searchTerm = "%$search%";
            $stmt->bindParam(':search', $searchTerm, PDO::PARAM_STR);
        }

        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    public function getHelperData($prodi_id) {
        $data = [];
        // Ambil Dosen sesuai prodi
        $stmt_dosen = $this->db->prepare("SELECT id, nama_dosen FROM dosen WHERE prodi_id = ? ORDER BY nama_dosen");
        $stmt_dosen->execute([$prodi_id]);
        $data['dosen'] = $stmt_dosen->fetchAll(PDO::FETCH_ASSOC);

        // Ambil data statis
        $data['hari'] = $this->db->query("SELECT * FROM hari ORDER BY id")->fetchAll(PDO::FETCH_ASSOC);
        $data['waktu'] = $this->db->query("SELECT * FROM waktu ORDER BY id")->fetchAll(PDO::FETCH_ASSOC);
        $data['ruang'] = $this->db->query("SELECT * FROM ruang ORDER BY nama_ruang")->fetchAll(PDO::FETCH_ASSOC);
        
        return $data;
    }

    public function findOrCreateMatakuliah($nama_matakuliah, $semester, $prodi_id) {
        // 1. Coba cari dulu
        $stmt_find = $this->db->prepare("SELECT id FROM mata_kuliah WHERE nama_matakuliah = ? AND prodi_id = ?");
        $stmt_find->execute([$nama_matakuliah, $prodi_id]);
        $result = $stmt_find->fetch(PDO::FETCH_ASSOC);

        if ($result) {
            // Jika ditemukan, kembalikan ID-nya
            return $result['id'];
        } else {
            // 2. Jika tidak ditemukan, buat baru
            // Kita butuh kode_mk unik, kita buat random sederhana
            $kode_mk = 'MK-' . strtoupper(substr(md5($nama_matakuliah), 0, 6));

            $stmt_create = $this->db->prepare("INSERT INTO mata_kuliah (kode_mk, nama_matakuliah, semester, prodi_id) VALUES (?, ?, ?, ?)");
            $stmt_create->execute([$kode_mk, $nama_matakuliah, $semester, $prodi_id]);
            
            // Kembalikan ID dari data yang baru dibuat
            return $this->db->lastInsertId();
        }
    }

    public function getMatakuliahNameById($id) {
        $stmt = $this->db->prepare("SELECT nama_matakuliah FROM mata_kuliah WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    public function insertJadwal($data) {
        $sql = "INSERT INTO jadwal (matakuliah_id, dosen_id, hari_id, waktu_id, ruang_id, prodi_id, semester)
                VALUES (:matakuliah_id, :dosen_id, :hari_id, :waktu_id, :ruang_id, :prodi_id, :semester)";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':matakuliah_id', $data['matakuliah_id']);
        $stmt->bindParam(':dosen_id', $data['dosen_id']);
        $stmt->bindParam(':hari_id', $data['hari_id']);
        $stmt->bindParam(':waktu_id', $data['waktu_id']);
        $stmt->bindParam(':ruang_id', $data['ruang_id']);
        $stmt->bindParam(':prodi_id', $data['prodi_id']);
        $stmt->bindParam(':semester', $data['semester']);
        return $stmt->execute();
    }
    
    public function getJadwalById($id, $prodi_id) {
        $stmt = $this->db->prepare("SELECT * FROM jadwal WHERE id = ? AND prodi_id = ? AND deleted_at IS NULL");
        $stmt->execute([$id, $prodi_id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    public function updateJadwal($id, $data) {
        $sql = "UPDATE jadwal SET 
                    matakuliah_id = :matakuliah_id, 
                    dosen_id = :dosen_id, 
                    hari_id = :hari_id, 
                    waktu_id = :waktu_id, 
                    ruang_id = :ruang_id, 
                    semester = :semester
                WHERE id = :id AND prodi_id = :prodi_id";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':matakuliah_id', $data['matakuliah_id']);
        $stmt->bindParam(':dosen_id', $data['dosen_id']);
        $stmt->bindParam(':hari_id', $data['hari_id']);
        $stmt->bindParam(':waktu_id', $data['waktu_id']);
        $stmt->bindParam(':ruang_id', $data['ruang_id']);
        $stmt->bindParam(':semester', $data['semester']);
        $stmt->bindParam(':id', $id);
        $stmt->bindParam(':prodi_id', $data['prodi_id']);
        return $stmt->execute();
    }

    public function softDelete($id, $prodi_id) {
        $stmt = $this->db->prepare("UPDATE jadwal SET deleted_at = NOW() WHERE id = ? AND prodi_id = ?");
        return $stmt->execute([$id, $prodi_id]);
    }
    
    public function getDeletedJadwal($prodi_id) {
        $sql = "SELECT 
                    j.id AS jadwal_id,
                    mk.nama_matakuliah,
                    d.nama_dosen,
                    j.semester,
                    j.deleted_at
                FROM jadwal j
                LEFT JOIN mata_kuliah mk ON j.matakuliah_id = mk.id
                LEFT JOIN dosen d ON j.dosen_id = d.id
                WHERE 
                    j.prodi_id = :prodi_id 
                    AND j.deleted_at IS NOT NULL
                ORDER BY j.deleted_at DESC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':prodi_id', $prodi_id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    public function restore($id, $prodi_id) {
        $stmt = $this->db->prepare("UPDATE jadwal SET deleted_at = NULL WHERE id = ? AND prodi_id = ?");
        return $stmt->execute([$id, $prodi_id]);
    }

    public function restoreAll($prodi_id) {
        $stmt = $this->db->prepare("UPDATE jadwal SET deleted_at = NULL WHERE deleted_at IS NOT NULL AND prodi_id = ?");
        return $stmt->execute([$prodi_id]);
    }

    public function softDeleteSelected(array $ids, $prodi_id) {
        // Pastikan array $ids tidak kosong
        if (empty($ids)) {
            return false;
        }
        // Buat placeholder (?) sebanyak jumlah ID
        $placeholders = implode(',', array_fill(0, count($ids), '?'));
        
        // Gabungkan ID dengan prodi_id untuk query
        $params = $ids;
        $params[] = $prodi_id;

        // Query UPDATE dengan klausa IN
        $stmt = $this->db->prepare("UPDATE jadwal SET deleted_at = NOW() WHERE id IN ($placeholders) AND prodi_id = ? AND deleted_at IS NULL");
        return $stmt->execute($params);
    }

    public function deletePermanent($id, $prodi_id) {
        // Hanya bisa hapus data yang memang sudah di soft delete dan milik prodi user
        $stmt = $this->db->prepare("DELETE FROM jadwal WHERE id = ? AND prodi_id = ? AND deleted_at IS NOT NULL");
        return $stmt->execute([$id, $prodi_id]);
    }

    public function deleteAllPermanent($prodi_id) {
        $stmt = $this->db->prepare("DELETE FROM jadwal WHERE prodi_id = ? AND deleted_at IS NOT NULL");
        return $stmt->execute([$prodi_id]);
    }

    public function deleteSelectedPermanent(array $ids, $prodi_id) {
        // Pastikan array $ids tidak kosong untuk mencegah error
        if (empty($ids)) {
            return false;
        }
        // Buat placeholder (?) sebanyak jumlah ID
        $placeholders = implode(',', array_fill(0, count($ids), '?'));
        
        // Gabungkan ID dengan prodi_id untuk query
        $params = $ids;
        $params[] = $prodi_id;

        // Query DELETE dengan klausa IN
        $stmt = $this->db->prepare("DELETE FROM jadwal WHERE id IN ($placeholders) AND prodi_id = ? AND deleted_at IS NOT NULL");
        return $stmt->execute($params);
    }
}
?>