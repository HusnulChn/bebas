<?php
require_once __DIR__ . "/../config/koneksi.php";
harus_admin();

$id = (int)($_GET['id'] ?? 0);
$cek = mysqli_query($koneksi, "SELECT * FROM produk WHERE id=$id");
$produk = mysqli_fetch_assoc($cek);
if (!$produk) { header("Location: produk.php?pesan=Produk tidak ditemukan"); exit; }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $nama = trim($_POST['nama_produk'] ?? '');
  $desk = trim($_POST['deskripsi'] ?? '');
  $harga = (int)($_POST['harga_per_kilo'] ?? 0);
  $stok = (float)($_POST['stok_kilo'] ?? 0);

  $stmt = mysqli_prepare($koneksi, "UPDATE produk SET nama_produk=?, deskripsi=?, harga_per_kilo=?, stok_kilo=? WHERE id=?");
  mysqli_stmt_bind_param($stmt, "ssidi", $nama, $desk, $harga, $stok, $id);
  mysqli_stmt_execute($stmt);
  header("Location: produk.php?pesan=Produk berhasil diupdate"); exit;
}

$judul = "Admin - Edit Produk";
$css = "../assets/css/admin.css";
include __DIR__ . "/../includes/header.php";
include __DIR__ . "/../includes/menu.php";
?>
<div class="container">
  <div class="card">
    <div class="card-title">Edit Produk</div>
    <form method="POST" class="form-grid">
      <div>
        <label>Nama Produk</label>
        <input name="nama_produk" value="<?= htmlspecialchars($produk['nama_produk']) ?>" required>
      </div>
      <div>
        <label>Harga / Kg</label>
        <input type="number" name="harga_per_kilo" value="<?= (int)$produk['harga_per_kilo'] ?>" required>
      </div>
      <div>
        <label>Stok (Kg)</label>
        <input type="number" step="0.01" name="stok_kilo" value="<?= htmlspecialchars($produk['stok_kilo']) ?>">
      </div>
      <div class="full">
        <label>Deskripsi</label>
        <textarea name="deskripsi" rows="3"><?= htmlspecialchars($produk['deskripsi']) ?></textarea>
      </div>
      <div class="full actions">
        <button class="btn" type="submit">Simpan</button>
        <a class="btn btn-ghost" href="produk.php">Kembali</a>
      </div>
    </form>
  </div>
</div>
<?php include __DIR__ . "/../includes/footer.php"; ?>
