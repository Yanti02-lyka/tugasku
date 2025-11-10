<?php include 'includes/head.php'; ?>

<div class="login-container">
  <div class="login-box">
    <h2>🌸 Admin Login</h2>
    <p>Silakan masuk untuk mengakses dashboard</p>

    <form action="index.php" method="GET" class="login-form">
      <div class="form-group">
        <label for="username">Username</label>
        <input type="text" id="username" name="username" placeholder="Masukkan username" required>
      </div>

      <div class="form-group">
        <label for="password">Password</label>
        <input type="password" id="password" name="password" placeholder="Masukkan password" required>
      </div>

      <button type="submit" class="btn-login">Masuk</button>

      <p class="register-link">Belum punya akun? <a href="#">Daftar</a></p>
    </form>
  </div>
</div>

<?php include 'includes/footer.php'; ?>
