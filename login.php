<?php
session_start();
if (isset($_SESSION['id_pengguna'])) {
  header('Location: dashboard.php');
  exit;
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Vendra - Login Administrator</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
  <link rel="stylesheet" href="css/style-login.css">
</head>

<body>

  <div class="login-container">

    <div class="login-card">

      <div class="login-header">
        <div class="login-icon">
          <i class="fas fa-lock"></i>
        </div>
        <div class="logo">
          VENDRA<span>.</span>
        </div>
        <h1 class="login-title">
          Login Administrator
        </h1>
        <p class="login-description">
          Silakan masuk untuk mengelola website Anda.
        </p>
      </div>

      <?php if (isset($_GET['error'])): ?>
        <div class="alert-error">
          Email atau password yang Anda masukkan salah!
        </div>
      <?php endif; ?>

      <form action="proses-login.php" method="post">

        <div class="form-group">
          <label for="email">Email</label>
          <div class="input-group">
            <span class="input-icon">
              <i class="far fa-envelope"></i>
            </span>
            <input type="email" name="email" id="email" class="form-control"
              placeholder="Masukkan email" autocomplete="username" required autofocus>
          </div>
        </div>

        <div class="form-group">
          <label for="password">Password</label>
          <div class="input-group">
            <span class="input-icon">
              <i class="fas fa-lock"></i>
            </span>
            <input type="password" name="password" id="password" class="form-control"
              placeholder="Masukkan password" autocomplete="current-password" required>
          </div>
        </div>

        <button type="submit" name="login" class="btn-login">
          <i class="fas fa-sign-in-alt"></i>
          Masuk
        </button>

        <button type="reset" name="batal" class="btn-reset">
          <i class="fas fa-undo"></i>
          Reset Form
        </button>

      </form>

      <div class="back-home">
        <a href="index.php">
          <i class="fas fa-arrow-left"></i>
          Kembali ke Beranda
        </a>
      </div>

    </div>

    <div class="copyright">
      &copy; <?= date('Y'); ?> Vendra. All Rights Reserved.
    </div>

  </div>

</body>

</html>