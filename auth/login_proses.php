<?php
require_once __DIR__ . "/../config/koneksi.php";

$username = trim($_POST['username'] ?? '');
$password = trim($_POST['password'] ?? '');

if ($username === '' || $password === '') {
  header("Location: login.php?pesan=Username dan password wajib diisi"); exit;
}

$stmt = mysqli_prepare($koneksi, "SELECT id, nama, username, role FROM users WHERE username=? AND password=SHA2(?,256) LIMIT 1");
mysqli_stmt_bind_param($stmt, "ss", $username, $password);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_assoc($result);

if (!$user) {
  header("Location: login.php?pesan=Login gagal. Cek username/password"); exit;
}

$_SESSION['user'] = $user;

if ($user['role'] === 'admin') {
  header("Location: ../admin/dashboard.php"); exit;
}
header("Location: ../pelanggan/dashboard.php"); exit;
