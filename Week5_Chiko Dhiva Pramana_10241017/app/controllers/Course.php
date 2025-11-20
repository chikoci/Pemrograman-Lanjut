<?php
require_once __DIR__ . '/../models/CourseModel.php';

class Course {
    private $model;
    public function __construct() {
        $this->model = new CourseModel();
    }

    private function checkAuth() {
        if (session_status() === PHP_SESSION_NONE) session_start();
        if (!isset($_SESSION['user'])) {
            header('Location: index.php?action=login');
            exit;
        }
    }

    public function index() {
        $this->checkAuth();
        $courses = $this->model->getAll();
        require_once __DIR__ . '/../views/courses/index.php';
    }

    public function create() {
    $this->checkAuth();
    // Ambil semua data untuk dropdown
    $students = $this->model->getStudents();
    $lecturers = $this->model->getLecturers();
    $rooms = $this->model->getRooms();
    $schedules = $this->model->getSchedules();

    require_once __DIR__ . '/../views/courses/create.php';
}


    public function store() {
    $this->checkAuth();
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $data = [
            'subject' => $_POST['subject'],
            'lecturer_id' => $_POST['lecturer_id'],
            'schedule_id' => $_POST['schedule_id'],
            'room_id' => $_POST['room_id'],
            'student_id' => $_POST['student_id']
        ];
        $this->model->create($data);
    }
    header('Location: index.php');
    exit;
}


    public function edit($id = null) {
    $this->checkAuth();
    if (!$id) {
        header('Location: index.php');
        exit;
    }

    $course = $this->model->getById($id);
    $lecturers = $this->model->getLecturers();
    $students = $this->model->getStudents();
    $rooms = $this->model->getRooms();
    $schedules = $this->model->getSchedules();

    require_once __DIR__ . '/../views/courses/edit.php';
}


    public function update($id = null) {
        $this->checkAuth();
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && $id) {
            $this->model->update($id, $_POST);
        }
        header('Location: index.php');
        exit;
    }

    public function delete($id = null) {
        $this->checkAuth();
        if ($id) $this->model->delete($id);
        header('Location: index.php');
        exit;
    }

    public function deleteSelected() {
        $this->checkAuth();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $ids = $_POST['ids'] ?? [];
            if (!empty($ids)) $this->model->deleteMultiple($ids);
        }
        header('Location: index.php');
        exit;
    }
}
?>
