<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sistem Penjadwalan</title>
    <link rel="stylesheet" href="<?php echo BASE_URL_ASSET; ?>/style.css">
</head>
<body class="auth-page"> 
    <div class="login-container">
        
        <h2>Login</h2> 
        <?php
        if (isset($_SESSION['error'])) {
            echo '<p class="error-message">' . $_SESSION['error'] . '</p>';
            unset($_SESSION['error']);
        }
        ?>

        <form action="<?php echo BASE_URL_ROUTE; ?>Auth/loginProcess" method="POST">
            <div>
                <input type="text" name="nim" placeholder="NIM / NIP / Surel" required>
            </div>
            <div>
                <input type="password" name="password" placeholder="Kata sandi" required>
            </div>
            <button type="submit">Masuk</button>
        </form>
        <div id="interactive-cat">🐈</div>        

    </div> 
</body>
</html>