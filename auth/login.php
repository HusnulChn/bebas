<?php
require_once __DIR__ . "/../config/koneksi.php";

if (isset($_SESSION['user'])) {
  if ($_SESSION['user']['role'] === 'admin') {
    header("Location: ../admin/dashboard.php"); exit;
  } else {
    header("Location: ../pelanggan/dashboard.php"); exit;
  }
}

$pesan = $_GET['pesan'] ?? '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $username = trim($_POST['username'] ?? '');
  $password = $_POST['password'] ?? '';

  $u = mysqli_query($koneksi, "SELECT * FROM users WHERE username='" . mysqli_real_escape_string($koneksi, $username) . "' LIMIT 1");
  $user = mysqli_fetch_assoc($u);

  if ($user && hash('sha256', $password) === $user['password']) {
    $_SESSION['user'] = [
      'id' => (int)$user['id'],
      'nama' => $user['nama'],
      'username' => $user['username'],
      'role' => $user['role']
    ];

    if ($user['role'] === 'admin') {
      header("Location: ../admin/dashboard.php"); exit;
    } else {
      header("Location: ../pelanggan/dashboard.php"); exit;
    }
  } else {
    $error = "Username atau password salah.";
  }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login | Kopi Pagar Alam</title>
  <link rel="stylesheet" href="../assets/css/pelanggan.css">
</head>
<body>

<div class="auth-wrap">
  <div class="auth-split">

    <div class="auth-form">
      <div class="welcome">
        <h1>Selamat Datang</h1>
        <p>di Kopi Pagar Alam</p>
      </div>

      <h2>Login</h2>

      <?php if ($pesan): ?>
        <div class="alert ok"><?= htmlspecialchars($pesan) ?></div>
      <?php endif; ?>

      <?php if ($error): ?>
        <div class="alert"><?= htmlspecialchars($error) ?></div>
      <?php endif; ?>

      <form method="POST">
        <label>Username</label>
        <input type="text" name="username" required>

        <label>Password</label>
        <input type="password" name="password" required>

        <button type="submit" class="btn">Masuk</button>
      </form>

      <div class="note">
        Belum punya akun? <a href="daftar.php"><b>Daftar</b></a>
      </div>
    </div>

    <div class="auth-image"></div>
  </div>
</div>

</body>
</html>
