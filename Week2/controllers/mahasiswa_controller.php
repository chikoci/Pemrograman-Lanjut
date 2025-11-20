<?php

$mahasiswa = [
    ["nim" => "2101001", "nama" => "Agus",  "jurusan" => "Informatika"],
    ["nim" => "2101002", "nama" => "Chiko", "jurusan" => "Sistem Informasi"],
];

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nim     = trim($_POST['nim'] ?? '');
    $nama    = trim($_POST['nama'] ?? '');
    $jurusan = trim($_POST['jurusan'] ?? '');


    if ($nim === '') {
        $errors['nim'] = 'NIM wajib diisi.';
    }
    if ($nama === '') {
        $errors['nama'] = 'Nama wajib diisi.';
    }
    if ($jurusan === '') {
        $errors['jurusan'] = 'Jurusan wajib diisi.';
    }

  if (empty($errors)) {
        $mahasiswa[] = [
            'nim' => $nim,
            'nama' => $nama,
            'jurusan' => $jurusan
        ];
    }
}

require __DIR__ .'/../views/mahasiswa_view.php';
?>