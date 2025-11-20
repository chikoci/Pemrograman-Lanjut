<?php
require_once __DIR__ . '/../../config/Database.php';

class CourseModel {
    private $conn;
    private $table = 'courses';
    private $lecturersTable = 'lecturers';
    private $studentsTable = 'students';
    private $roomsTable = 'rooms';
    private $scheduleTable = 'schedules';

    public function __construct() {
        $db = new Database();
        $this->conn = $db->getConnection();
    }

    // =======================================================
    // 🔹 Ambil koneksi database
    // =======================================================
    public function getConn() {
        return $this->conn;
    }

    // =======================================================
    // 🔹 Ambil semua data (JOIN 5 tabel)
    // =======================================================
    public function getAll() {
        $sql = "
            SELECT 
                c.id,
                c.subject,
                l.name AS lecturer_name,
                s.day,
                s.time_slot,
                r.room_name,
                st.name AS student_name
            FROM {$this->table} c
            LEFT JOIN {$this->lecturersTable} l ON c.lecturer_id = l.id
            LEFT JOIN {$this->scheduleTable} s ON c.schedule_id = s.id
            LEFT JOIN {$this->roomsTable} r ON c.room_id = r.id
            LEFT JOIN {$this->studentsTable} st ON c.student_id = st.id
            ORDER BY FIELD(s.day,'Senin','Selasa','Rabu','Kamis','Jumat','Sabtu','Minggu'), s.time_slot
        ";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // =======================================================
    // 🔹 Ambil data berdasarkan ID
    // =======================================================
    public function getById($id) {
        $stmt = $this->conn->prepare("
            SELECT 
                c.id,
                c.subject,
                c.lecturer_id,
                c.schedule_id,
                c.room_id,
                c.student_id
            FROM {$this->table} c
            WHERE c.id = :id
        ");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // =======================================================
    // 🔹 Tambah data mata kuliah baru
    // =======================================================
    public function create($data) {
        $sql = "
            INSERT INTO {$this->table} 
            (subject, lecturer_id, schedule_id, room_id, student_id)
            VALUES (:subject, :lecturer_id, :schedule_id, :room_id, :student_id)
        ";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([
            ':subject' => $data['subject'],
            ':lecturer_id' => $data['lecturer_id'],
            ':schedule_id' => $data['schedule_id'],
            ':room_id' => $data['room_id'],
            ':student_id' => $data['student_id']
        ]);
    }

    // =======================================================
    // 🔹 Update data berdasarkan ID
    // =======================================================
    public function update($id, $data) {
        $sql = "
            UPDATE {$this->table}
            SET subject = :subject,
                lecturer_id = :lecturer_id,
                schedule_id = :schedule_id,
                room_id = :room_id,
                student_id = :student_id
            WHERE id = :id
        ";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([
            ':subject' => $data['subject'],
            ':lecturer_id' => $data['lecturer_id'],
            ':schedule_id' => $data['schedule_id'],
            ':room_id' => $data['room_id'],
            ':student_id' => $data['student_id'],
            ':id' => $id
        ]);
    }

    // =======================================================
    // 🔹 Hapus data berdasarkan ID
    // =======================================================
    public function delete($id) {
        $stmt = $this->conn->prepare("DELETE FROM {$this->table} WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }

    // =======================================================
    // 🔹 Hapus banyak data sekaligus
    // =======================================================
    public function deleteMultiple($ids) {
        if (empty($ids)) return false;
        $in = str_repeat('?,', count($ids) - 1) . '?';
        $stmt = $this->conn->prepare("DELETE FROM {$this->table} WHERE id IN ($in)");
        return $stmt->execute($ids);
    }

    // =======================================================
    // 🔹 Dapatkan data untuk dropdown (relasi tabel)
    // =======================================================
    public function getLecturers() {
        $stmt = $this->conn->query("SELECT id, name FROM {$this->lecturersTable}");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getStudents() {
        $stmt = $this->conn->query("SELECT id, name, nim FROM {$this->studentsTable}");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getRooms() {
        $stmt = $this->conn->query("SELECT id, room_name FROM {$this->roomsTable}");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getSchedules() {
        $stmt = $this->conn->query("SELECT id, day, time_slot FROM {$this->scheduleTable}");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>
