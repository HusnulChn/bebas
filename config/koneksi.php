<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "db_kopi_pagaralam"; // samakan dengan database kamu

$koneksi = mysqli_connect($host, $user, $pass, $db);
if (!$koneksi) {
  die("Koneksi database gagal: " . mysqli_connect_error());
}
mysqli_set_charset($koneksi, "utf8mb4");
session_start();

function harus_login() {
  if (!isset($_SESSION['user'])) {
    header("Location: ../auth/login.php?pesan=Silakan login dulu");
    exit;
  }
}

function harus_admin() {
  harus_login();
  if (($_SESSION['user']['role'] ?? '') !== 'admin') {
    header("Location: ../pelanggan/dashboard.php");
    exit;
  }
}

function harus_pembeli() {
  harus_login();
  if (($_SESSION['user']['role'] ?? '') !== 'pembeli') {
    header("Location: ../admin/dashboard.php");
    exit;
  }
}

function rupiah($angka) {
  return "Rp " . number_format((int)$angka, 0, ',', '.');
}
?>
