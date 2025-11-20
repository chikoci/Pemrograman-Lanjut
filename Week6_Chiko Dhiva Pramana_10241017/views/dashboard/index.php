<div class="container">
    <h2>Selamat Datang, <?php echo htmlspecialchars($data['nama']); ?>!</h2>
    <p>Anda telah berhasil login ke Sistem Informasi Penjadwalan.</p>
    <p>Gunakan navigasi untuk melihat jadwal Anda atau mengelola data (jika Anda admin).</p>
    
    <a href="<?php echo BASE_URL_ROUTE; ?>Jadwal" class="btn">Lihat Jadwal Saya</a>
</div>