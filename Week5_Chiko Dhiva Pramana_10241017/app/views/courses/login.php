<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Login Admin</title>
  <link rel="stylesheet" href="/Week5_Chiko%20Dhiva%20Pramana_10241017/assets/css/style.css">
</head>
<body>
  <div class="table-wrapper" style="max-width:420px; margin-top:120px;">
    <h2 style="text-align:center; color:#fff;">Login Admin</h2>

    <?php if(isset($error)): ?>
      <div class="error" style="color:#fff; text-align:center; margin-bottom:12px;">
        <?= htmlspecialchars($error) ?>
      </div>
    <?php endif; ?>

    <form action="index.php?action=login" method="post">
      <label>Username</label>
      <input type="text" name="username" required>

      <label>Password</label>
      <input type="password" name="password" required>

      <div class="actions">
        <button class="btn" type="submit">Login</button>
      </div>
    </form>
  </div>

  <script>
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
      heart.addEventListener('animationend', () => heart.remove());
    }
  </script>
</body>
</html>
