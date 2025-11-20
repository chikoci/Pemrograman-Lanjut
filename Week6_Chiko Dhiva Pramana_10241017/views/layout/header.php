<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Penjadwalan Kuliah</title>
    <link rel="stylesheet" href="<?php echo BASE_URL_ASSET; ?>/style.css">
</head>
<body>

<nav>
    <ul>
        <?php if (isset($_SESSION['user'])): ?>
            <li><a href="<?php echo BASE_URL_ROUTE; ?>Dashboard">Dashboard</a></li>
            <li><a href="<?php echo BASE_URL_ROUTE; ?>Jadwal">Lihat Jadwal</a></li>
            <li><a href="<?php echo BASE_URL_ROUTE; ?>Jadwal/create">Tambah Jadwal</a></li>
            <li class="user-info">
                Selamat datang, <?php echo htmlspecialchars($_SESSION['user']['nama_lengkap']); ?>
                ( <a href="<?php echo BASE_URL_ROUTE; ?>Auth/logout" style="color: #ffccccff;">Logout</a> )
            </li>
        <?php else: ?>
            <li><a href="<?php echo BASE_URL_ROUTE; ?>Auth">Login</a></li>
        <?php endif; ?>
    </ul>
</nav>

<main>
    <?php if (isset($_SESSION['success_message'])): ?>
        <div class="container"> <div class="success-message">
                <?php 
                    echo htmlspecialchars($_SESSION['success_message']); 
                    unset($_SESSION['success_message']); // Hapus pesan agar tidak muncul lagi
                ?>
            </div>
        </div>
    <?php endif; ?>