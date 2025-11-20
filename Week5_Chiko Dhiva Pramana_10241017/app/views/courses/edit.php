<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Edit Mata Kuliah</title>
  <link rel="stylesheet" href="/Week5_Chiko%20Dhiva%20Pramana_10241017/assets/css/style.css">
</head>
<body>
  <h1 class="page-title"><span>Edit Mata Kuliah</span></h1>

  <div class="table-wrapper">
    <?php if(!$course){ echo "<p>Data tidak ditemukan.</p>"; exit; } ?>

    <form action="index.php?action=update&id=<?= $course['id'] ?>" method="post">
      
      <!-- 🔹 Mata Kuliah -->
      <label>Mata Kuliah</label>
      <input type="text" name="subject" value="<?= htmlspecialchars($course['subject']) ?>" required>

      <!-- 🔹 Dosen Pengampu -->
      <label>Dosen Pengampu</label>
      <select name="lecturer_id" required>
        <option value="">-- Pilih Dosen --</option>
        <?php foreach($lecturers as $l): ?>
          <option value="<?= $l['id'] ?>" <?= $course['lecturer_id']==$l['id']?'selected':'' ?>>
            <?= htmlspecialchars($l['name']) ?>
          </option>
        <?php endforeach; ?>
      </select>

      <!-- 🔹 Mahasiswa -->
      <label>Mahasiswa</label>
      <select name="student_id" required>
        <option value="">-- Pilih Mahasiswa --</option>
        <?php foreach($students as $s): ?>
          <option value="<?= $s['id'] ?>" <?= $course['student_id']==$s['id']?'selected':'' ?>>
            <?= htmlspecialchars($s['name']) ?> (<?= $s['nim'] ?>)
          </option>
        <?php endforeach; ?>
      </select>

      <!-- 🔹 Jadwal -->
      <label>Jadwal</label>
      <select name="schedule_id" required>
        <option value="">-- Pilih Hari & Waktu --</option>
        <?php foreach($schedules as $sch): ?>
          <option value="<?= $sch['id'] ?>" <?= $course['schedule_id']==$sch['id']?'selected':'' ?>>
            <?= htmlspecialchars($sch['day']) ?> - <?= htmlspecialchars($sch['time_slot']) ?>
          </option>
        <?php endforeach; ?>
      </select>

      <!-- 🔹 Ruangan -->
      <label>Ruangan</label>
      <select name="room_id" required>
        <option value="">-- Pilih Ruangan --</option>
        <?php foreach($rooms as $r): ?>
          <option value="<?= $r['id'] ?>" <?= $course['room_id']==$r['id']?'selected':'' ?>>
            <?= htmlspecialchars($r['room_name']) ?>
          </option>
        <?php endforeach; ?>
      </select>

      <div class="actions">
        <button type="submit" class="btn">Update</button>
        <a href="index.php" class="btn ghost">Kembali</a>
      </div>
    </form>
  </div>

  <script>
    // Animasi love beterbangan 💕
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
