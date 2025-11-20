<?php
  $nama        = "Chiko Dhiva Pramana";
  $nim         = "10241017";
  $jurusan     = "Sistem Informasi";
  $tahun_lahir = 2005;

  $usia = date("Y") - $tahun_lahir;
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Biodata</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <h1 class="judul">Biodata Saya</h1>

  <div class="card">
    <p><b>Nama:</b> <?= $nama ?></p>
    <p><b>NIM:</b> <?= $nim ?></p>
    <p><b>Jurusan:</b> <?= $jurusan ?></p>
    <p><b>Usia:</b> <?= $usia ?> tahun</p>
  </div>
</body>
</html>
