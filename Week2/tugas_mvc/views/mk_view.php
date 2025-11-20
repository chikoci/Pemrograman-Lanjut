<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Data Mata Kuliah</title>
  <style>
    body { font-family: Arial, sans-serif; max-width: 900px; margin: 24px auto; background: linear-gradient(135deg, #90ffecff, #ffffffff); }
    table { border-collapse: collapse; width: 100%; margin-bottom: 20px; }
    th, td { border: 1px solid #ddddddff; padding: 8px; }
    th { background: #f5f5f5ff; text-align: left; }
    .error { color: red; font-style: italic; margin: 4px 0 8px; }
    form > div { margin-bottom: 12px; }
    input, select { width: 100%; padding: 8px; box-sizing: border-box; }
    button { padding: 8px 14px; cursor: pointer; }
  </style>
</head>
<body>
  <h1>Data Mata Kuliah</h1>

  <form method="GET" style="margin-bottom:20px;">
    <input type="text" name="q" placeholder="Cari nama..." value="<?= htmlspecialchars($_GET['q'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
    <select name="sks">
      <option value="0">Semua SKS</option>
      <?php for ($i=1; $i<=6; $i++): ?>
        <option value="<?= $i ?>" <?= (($_GET['sks'] ?? '') == $i) ? 'selected' : '' ?>><?= $i ?></option>
      <?php endfor; ?>
    </select>
    <button type="submit">Cari</button>
  </form>

  <table>
    <thead>
      <tr>
        <th>Kode</th>
        <th>Nama</th>
        <th>SKS</th>
        <th>Semester</th>
        <th>Aksi</th>
      </tr>
    </thead>
    <tbody>
      <?php if (!empty($matakuliah)) : ?>
        <?php foreach ($matakuliah as $mk) : ?>
          <tr>
            <td><?= htmlspecialchars($mk['kode'], ENT_QUOTES, 'UTF-8') ?></td>
            <td><?= htmlspecialchars($mk['nama'], ENT_QUOTES, 'UTF-8') ?></td>
            <td><?= htmlspecialchars($mk['sks'], ENT_QUOTES, 'UTF-8') ?></td>
            <td><?= htmlspecialchars($mk['semester'], ENT_QUOTES, 'UTF-8') ?></td>
            <td><a href="?delete=<?= urlencode($mk['kode']) ?>" onclick="return confirm('Hapus mata kuliah <?= htmlspecialchars($mk['nama']) ?>?')">Hapus</a></td>
          </tr>
        <?php endforeach; ?>
      <?php else : ?>
        <tr><td colspan="5" style="text-align:center;">Tidak ada data.</td></tr>
      <?php endif; ?>
    </tbody>
  </table>

  <h2>Tambah Mata Kuliah Baru</h2>
  <form method="POST">
    <div>
      <label>Kode</label>
      <input type="text" name="kode" value="<?= isset($_POST['kode']) ? htmlspecialchars($_POST['kode'], ENT_QUOTES, 'UTF-8') : '' ?>">
      <?php if (isset($errors['kode'])) : ?><p class="error"><?= $errors['kode']; ?></p><?php endif; ?>
    </div>

    <div>
      <label>Nama</label>
      <input type="text" name="nama" value="<?= isset($_POST['nama']) ? htmlspecialchars($_POST['nama'], ENT_QUOTES, 'UTF-8') : '' ?>">
      <?php if (isset($errors['nama'])) : ?><p class="error"><?= $errors['nama']; ?></p><?php endif; ?>
    </div>

    <div>
      <label>SKS</label>
      <input type="number" name="sks" value="<?= isset($_POST['sks']) ? htmlspecialchars($_POST['sks'], ENT_QUOTES, 'UTF-8') : '' ?>">
      <?php if (isset($errors['sks'])) : ?><p class="error"><?= $errors['sks']; ?></p><?php endif; ?>
    </div>

    <div>
      <label>Semester</label>
      <select name="semester">
        <option value="">Pilih Semester</option>
        <?php for ($i=1; $i<=8; $i++): ?>
          <option value="<?= $i ?>" <?= (($_POST['semester'] ?? '') == $i) ? 'selected' : '' ?>><?= $i ?></option>
        <?php endfor; ?>
      </select>
      <?php if (isset($errors['semester'])) : ?><p class="error"><?= $errors['semester']; ?></p><?php endif; ?>
    </div>

    <button type="submit">Simpan</button>
  </form>
</body>
</html>
