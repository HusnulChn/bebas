<?php
require_once __DIR__ . "/../config/koneksi.php";
harus_admin();

$judul = "Admin - Dashboard";
$css = "../assets/css/admin.css";
include __DIR__ . "/../includes/header.php";
include __DIR__ . "/../includes/menu.php";

$produk = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) AS n FROM produk"))['n'] ?? 0;
$pesanan = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) AS n FROM pesanan"))['n'] ?? 0;
$menunggu = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) AS n FROM pesanan WHERE status_pesanan='menunggu'"))['n'] ?? 0;
?>
<div class="container">
  <div class="grid-3">
    <div class="card">
      <div class="card-title">Total Produk</div>
      <div class="card-value"><?= (int)$produk ?></div>
    </div>
    <div class="card">
      <div class="card-title">Total Pesanan</div>
      <div class="card-value"><?= (int)$pesanan ?></div>
    </div>
    <div class="card">
      <div class="card-title">Menunggu Diproses</div>
      <div class="card-value"><?= (int)$menunggu ?></div>
    </div>
  </div>

  <div class="card mt">
    <div class="card-title">Aksi Cepat</div>
    <div class="actions">
      <a class="btn" href="produk.php">Kelola Produk</a>
      <a class="btn btn-ghost" href="pesanan.php">Lihat Pesanan</a>
    </div>
  </div>
</div>
<?php include __DIR__ . "/../includes/footer.php"; ?>
