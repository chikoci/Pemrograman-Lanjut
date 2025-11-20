<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Konfirmasi Logout</title>
  <link rel="stylesheet" href="/Week5_Chiko%20Dhiva%20Pramana_10241017/assets/css/style.css">
</head>
<body>
  <h1 class="page-title">Yakin Ingin Logout?</h1>

  <div class="table-wrapper" style="max-width:500px; text-align:center;">
    <p style="font-size:18px; color:white; margin-bottom:30px;">
      Apakah kamu yakin ingin keluar dari akun ini?  
      Semua data akan tetap tersimpan aman
    </p>

    <div class="actions" style="justify-content:center;">
      <a href="index.php?action=index" class="btn" style="background:linear-gradient(90deg,#ff7ca8,#ffb6c1);">Batal</a>
      <a href="index.php?action=doLogout" class="btn" style="background:linear-gradient(90deg,#ff4d6d,#ff005d);">Ya, Logout</a>
    </div>
  </div>

  <script>
    // Efek love beterbangan
    const numHearts = 30;
    for (let i = 0; i < numHearts; i++) {
      const heart = document.createElement('div');
      heart.className = 'heart';
      heart.textContent = '❤';
      heart.style.left = Math.random() * 100 + 'vw';
      heart.style.fontSize = (28 + Math.random() * 30) + 'px';
      heart.style.animationDuration = (6 + Math.random() * 5) + 's';
      heart.style.animationDelay = (Math.random() * 1) + 's';
      document.body.appendChild(heart);

      heart.addEventListener('animationend', () => {
        heart.remove();
        const newHeart = heart.cloneNode(true);
        newHeart.style.left = Math.random() * 100 + 'vw';
        newHeart.style.fontSize = (28 + Math.random() * 30) + 'px';
        newHeart.style.animationDuration = (6 + Math.random() * 5) + 's';
        newHeart.style.animationDelay = (Math.random() * 1) + 's';
        document.body.appendChild(newHeart);
      });
    }
  </script>
</body>
</html>
