<?php

require_once __DIR__ . '/../models/MataKuliah.php';

$matakuliah = [
    ["kode" => "TP001", "nama" => "Pemrograman Dasar", "sks" => 3, "semester" => 1],
    ["kode" => "SI010", "nama" => "Basis Data", "sks" => 4, "semester" => 3],
    ["kode" => "ST016", "nama" => "Metode Numerik", "sks" => 3, "semester" => 3],
    ["kode" => "SI110", "nama" => "Pemrograman Terstruktur", "sks" => 4, "semester" => 2],
    ["kode" => "ST116", "nama" => "Aljabar Linear", "sks" => 3, "semester" => 1],
];

$errors = [];

if (isset($_GET['delete'])) {
    $delKode = preg_replace('/[^A-Z0-9]/', '', $_GET['delete']);
    $matakuliah = array_filter($matakuliah, fn($mk) => $mk['kode'] !== $delKode);
}

if (!empty($_GET['q']) || !empty($_GET['sks'])) {
    $q = strtolower(trim($_GET['q'] ?? ''));
    $sksFilter = intval($_GET['sks'] ?? 0);

    $matakuliah = array_filter($matakuliah, function($mk) use ($q, $sksFilter) {
        $namaMatch = $q === '' || strpos(strtolower($mk['nama']), $q) !== false;
        $sksMatch = $sksFilter === 0 || intval($mk['sks']) === $sksFilter;
        return $namaMatch && $sksMatch;
    });
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $kode = trim($_POST['kode'] ?? '');
    $nama = trim($_POST['nama'] ?? '');
    $sks = trim($_POST['sks'] ?? '');
    $semester = trim($_POST['semester'] ?? '');

    $nama = preg_replace('/\s+/', ' ', $nama);

    if ($kode === '') {
        $errors['kode'] = 'Kode wajib diisi.';
    } elseif (!preg_match('/^[A-Z]{2,4}\d{3}$/', $kode)) {
        $errors['kode'] = 'Format kode salah (contoh: IF101, TI202).';
    } elseif (array_search($kode, array_column($matakuliah, 'kode')) !== false) {
        $errors['kode'] = 'Kode sudah terdaftar.';
    }

    if ($nama === '') {
        $errors['nama'] = 'Nama wajib diisi.';
    } elseif (strlen($nama) < 3 || strlen($nama) > 50) {
        $errors['nama'] = 'Nama harus 3–50 karakter.';
    }

    if ($sks === '') {
        $errors['sks'] = 'SKS wajib diisi.';
    } elseif (!ctype_digit($sks) || $sks < 1 || $sks > 6) {
        $errors['sks'] = 'SKS harus 1–6.';
    }

    if ($semester === '') {
        $errors['semester'] = 'Semester wajib diisi.';
    } elseif (!ctype_digit($semester) || $semester < 1 || $semester > 8) {
        $errors['semester'] = 'Semester harus 1–8.';
    }

    if (empty($errors)) {
        $matakuliah[] = [
            'kode' => $kode,
            'nama' => $nama,
            'sks' => (int)$sks,
            'semester' => (int)$semester,
        ];
    }
}

require __DIR__ . '/../views/mk_view.php';
