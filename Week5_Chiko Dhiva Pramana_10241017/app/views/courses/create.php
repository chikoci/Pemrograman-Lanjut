<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Tambah Mata Kuliah</title>
  <link rel="stylesheet" href="/Week5_Chiko%20Dhiva%20Pramana_10241017/assets/css/style.css">
</head>
<body>
  <h1 class="page-title"><span>Tambah Mata Kuliah</span></h1>

  <div class="table-wrapper">
    <form action="index.php?action=store" method="post">

      <!-- 🔹 Pilih Mahasiswa -->
      <label>Mahasiswa</label>
      <select name="student_id" required>
        <option value="">-- Pilih Mahasiswa --</option>
        <?php foreach($students as $st): ?>
          <option value="<?= $st['id'] ?>"><?= htmlspecialchars($st['name']) ?> (<?= $st['nim'] ?>)</option>
        <?php endforeach; ?>
      </select>

      <!-- 🔹 Pilih Dosen -->
      <label>Dosen Pengampu</label>
      <select name="lecturer_id" required>
        <option value="">-- Pilih Dosen --</option>
        <?php foreach($lecturers as $l): ?>
          <option value="<?= $l['id'] ?>"><?= htmlspecialchars($l['name']) ?></option>
        <?php endforeach; ?>
      </select>

      <!-- 🔹 Pilih Jadwal -->
      <label>Jadwal (Hari & Waktu)</label>
      <select name="schedule_id" required>
        <option value="">-- Pilih Hari & Waktu --</option>
        <?php foreach($schedules as $s): ?>
          <option value="<?= $s['id'] ?>"><?= htmlspecialchars($s['day']) ?> - <?= htmlspecialchars($s['time_slot']) ?></option>
        <?php endforeach; ?>
      </select>

      <!-- 🔹 Pilih Ruangan -->
      <label>Ruangan</label>
      <select name="room_id" required>
        <option value="">-- Pilih Ruangan --</option>
        <?php foreach($rooms as $r): ?>
          <option value="<?= $r['id'] ?>"><?= htmlspecialchars($r['room_name']) ?></option>
        <?php endforeach; ?>
      </select>

      <!-- 🔹 Nama Mata Kuliah -->
      <label>Mata Kuliah</label>
      <input type="text" name="subject" placeholder="Contoh: Pemrograman Lanjut" required>

      <div class="actions">
        <button type="submit" class="btn">Simpan</button>
        <a href="index.php" class="btn ghost">Kembali</a>
      </div>
    </form>
  </div>

  <script>
    // 🔹 Animasi love beterbangan
    const numHearts = 40;
    for (let i = 0; i < numHearts; i++) {
      const heart = document.createElement('div');
      heart.className = 'heart';
      heart.textContent = '❤';
      heart.style.left = Math.random() * 100 + 'vw';
      heart.style.fontSize = (30 + Math.random() * 35) + 'px';
      heart.style.animationDuration = (6 + Math.random() * 5) + 's';
      heart.style.animationDelay = (Math.random() * 1) + 's';
      document.body.appendChild(heart);

      heart.addEventListener('animationend', () => {
        heart.remove();
        const newHeart = heart.cloneNode(true);
        newHeart.style.left = Math.random() * 100 + 'vw';
        newHeart.style.fontSize = (30 + Math.random() * 35) + 'px';
        newHeart.style.animationDuration = (6 + Math.random() * 5) + 's';
        newHeart.style.animationDelay = (Math.random() * 1) + 's';
        document.body.appendChild(newHeart);
      });
    }
  </script>
</body>
</html>
