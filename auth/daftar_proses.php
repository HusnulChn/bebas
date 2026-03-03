<?php
require_once __DIR__ . "/../config/koneksi.php";

$nama     = trim($_POST['nama'] ?? '');
$username = trim($_POST['username'] ?? '');
$password = trim($_POST['password'] ?? '');

if ($nama === '' || $username === '' || $password === '') {
  header("Location: daftar.php?pesan=Semua field wajib diisi"); exit;
}

if (strlen($username) < 4) {
  header("Location: daftar.php?pesan=Username minimal 4 karakter"); exit;
}
if (strlen($password) < 4) {
  header("Location: daftar.php?pesan=Password minimal 4 karakter"); exit;
}

$cek = mysqli_prepare($koneksi, "SELECT id FROM users WHERE username=? LIMIT 1");
mysqli_stmt_bind_param($cek, "s", $username);
mysqli_stmt_execute($cek);
$res = mysqli_stmt_get_result($cek);

if (mysqli_fetch_assoc($res)) {
  header("Location: daftar.php?pesan=Username sudah dipakai"); exit;
}

$stmt = mysqli_prepare($koneksi, "INSERT INTO users (nama, username, password, role) VALUES (?,?,SHA2(?,256),'pembeli')");
mysqli_stmt_bind_param($stmt, "sss", $nama, $username, $password);
mysqli_stmt_execute($stmt);

header("Location: login.php?pesan=Registrasi berhasil. Silakan login");
exit;
