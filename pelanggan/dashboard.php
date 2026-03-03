<?php
require_once __DIR__ . "/../config/koneksi.php";
harus_pembeli();

$judul = "Pelanggan - Dashboard";
$css = "../assets/css/pelanggan.css";
include __DIR__ . "/../includes/header.php";
include __DIR__ . "/../includes/menu.php";

$rows = mysqli_query($koneksi, "SELECT * FROM produk ORDER BY id DESC");
?>
<div class="container">
  <div class="hero">
    <div>
      <h1>Kopi Khas Pagar Alam</h1>
      <p>Beli kopi per <b>Kg</b>. Setelah admin <b>dikirim</b>, kamu klik <b>Sudah diterima</b>.</p>
    </div>

  </div>

  <div class="grid-3 mt">
    <?php while($p = mysqli_fetch_assoc($rows)): ?>
      <div class="card">
        <?php if(!empty($p['gambar'])): ?>
          <img class="produk-img" src="../assets/img/produk/<?= htmlspecialchars($p['gambar']) ?>" alt="gambar produk">
        <?php endif; ?>

        <div class="card-title"><?= htmlspecialchars($p['nama_produk']) ?></div>
        <div class="price"><?= rupiah($p['harga_per_kilo']) ?> / Kg</div>
        <div class="muted"><?= htmlspecialchars($p['deskripsi']) ?></div>
        <div class="muted small">Stok: <?= htmlspecialchars($p['stok_kilo']) ?> Kg</div>

        <div class="actions mt">
          <a class="btn" href="beli.php?id=<?= (int)$p['id'] ?>">Beli</a>
        </div>
      </div>
    <?php endwhile; ?>
  </div>
</div>
<?php include __DIR__ . "/../includes/footer.php"; ?>
