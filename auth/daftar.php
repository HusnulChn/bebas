<?php
require_once __DIR__ . "/../config/koneksi.php";

if (isset($_SESSION['user'])) {
  header("Location: ../pelanggan/dashboard.php"); exit;
}

$pesan = $_GET['pesan'] ?? '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $nama = trim($_POST['nama'] ?? '');
  $username = trim($_POST['username'] ?? '');
  $password = $_POST['password'] ?? '';

  if ($nama === '' || $username === '' || $password === '') {
    $error = "Semua field wajib diisi.";
  } else {
    $cek = mysqli_query($koneksi, "SELECT id FROM users WHERE username='" . mysqli_real_escape_string($koneksi, $username) . "' LIMIT 1");
    if (mysqli_fetch_assoc($cek)) {
      $error = "Username sudah dipakai.";
    } else {
      $hash = hash('sha256', $password);
      $stmt = mysqli_prepare($koneksi, "INSERT INTO users (nama, username, password, role) VALUES (?,?,?, 'pembeli')");
      mysqli_stmt_bind_param($stmt, "sss", $nama, $username, $hash);
      mysqli_stmt_execute($stmt);

      header("Location: login.php?pesan=Registrasi berhasil, silakan login");
      exit;
    }
  }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Registrasi | Kopi Pagar Alam</title>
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

      <h2>Registrasi</h2>

      <?php if ($pesan): ?>
        <div class="alert ok"><?= htmlspecialchars($pesan) ?></div>
      <?php endif; ?>

      <?php if ($error): ?>
        <div class="alert"><?= htmlspecialchars($error) ?></div>
      <?php endif; ?>

      <form method="POST">
        <label>Nama</label>
        <input type="text" name="nama" required>

        <label>Username</label>
        <input type="text" name="username" required>

        <label>Password</label>
        <input type="password" name="password" required>

        <button type="submit" class="btn">Daftar</button>
      </form>

      <div class="note">
        Sudah punya akun? <a href="login.php"><b>Login</b></a>
      </div>
    </div>

    <div class="auth-image"></div>
  </div>
</div>

</body>
</html>
