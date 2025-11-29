<?php session_start(); ?>
<!DOCTYPE html>
<html lang="az">
<head>
  <meta charset="UTF-8">
  <link rel="stylesheet" href="style1.css">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Giriş</title>
</head>
<body>
  <div class="login-container">
    <div class="login-header">
      <h2>Xoş Gəlmisiniz</h2>
      <p>Admin panelinə daxil olun</p>
    </div>

    <form action="check_login.php" method="POST">
      <div class="input-group">
        <label for="username">İstifadəçi adı</label>
        <input type="text" id="username" name="username" placeholder="İstifadəçi adınızı daxil edin" required>
      </div>

      <div class="input-group">
        <label for="password">Parol</label>
        <input type="password" id="password" name="password" placeholder="Parolunuzu daxil edin" required>
      </div>
      <button type="submit" class="btn-login">Daxil ol</button>

      <?php if (!empty($_GET['error'])): ?>
        <div class="error-message">
          <?php echo htmlspecialchars($_GET['error']); ?>
        </div>
      <?php endif; ?>
    </form>
  </div>
</body>
</html>