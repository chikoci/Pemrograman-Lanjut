<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Jadwal Mata Kuliah Mingguan</title>
  <link rel="stylesheet" href="/Week5_Chiko%20Dhiva%20Pramana_10241017/assets/css/style.css">
</head>
<body>
  <h1 class="page-title"><span>Jadwal Mata Kuliah Mingguan</span></h1>

  <div class="table-wrapper">

    <!-- 🔹 Tombol di atas tabel -->
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:22px; flex-wrap:wrap; gap:12px;">
      <div style="display:flex; gap:10px;">
        <a class="btn" href="index.php?action=create">+ Tambah Mata Kuliah</a>
        <a class="btn" href="index.php?action=logoutConfirm">Logout</a>
      </div>

      <form action="index.php?action=deleteSelected" method="post" onsubmit="return confirm('Hapus semua yang dipilih?')" style="margin:0;">
        <button type="submit" class="btn" style="background:linear-gradient(90deg,#ff4d6d,#ff005d);">Hapus Terpilih</button>
      </form>
    </div>

    <!-- 🔹 Tabel jadwal di tengah -->
    <div style="display:flex; justify-content:center;">
      <table class="activity-list" style="max-width:1050px;">
        <thead>
          <tr>
            <th><input type="checkbox" id="checkAll"></th>
            <th>Hari</th>
            <th>Waktu</th>
            <th>Mata Kuliah</th>
            <th>Dosen Pengampu</th>
            <th>Ruangan</th>
            <th>Mahasiswa</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php if(!empty($courses)): foreach($courses as $c): ?>
          <tr>
            <td><input type="checkbox" name="ids[]" value="<?= $c['id'] ?>"></td>
            <td><?= htmlspecialchars($c['day']) ?></td>
            <td><?= htmlspecialchars($c['time_slot']) ?></td>
            <td><?= htmlspecialchars($c['subject']) ?></td>
            <td><?= htmlspecialchars($c['lecturer_name']) ?></td>
            <td><?= htmlspecialchars($c['room_name']) ?></td>
            <td><?= htmlspecialchars($c['student_name']) ?></td>
            <td>
              <a class="small" href="index.php?action=edit&id=<?= $c['id'] ?>">Edit</a> |
              <a class="small del" href="index.php?action=delete&id=<?= $c['id'] ?>" onclick="return confirm('Hapus data ini?')">Hapus</a>
            </td>
          </tr>
          <?php endforeach; else: ?>
            <tr><td colspan="8">Belum ada data</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>

  <!-- 🔹 Script checkbox all -->
  <script>
    document.addEventListener('DOMContentLoaded', function(){
      const checkAll = document.getElementById('checkAll');
      if(checkAll){
        checkAll.addEventListener('change', function(){
          document.querySelectorAll('input[name="ids[]"]').forEach(cb => cb.checked = checkAll.checked);
        });
      }
    });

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
