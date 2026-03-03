<?php
require_once __DIR__ . "/../config/koneksi.php";
harus_pembeli();

$id = (int)($_GET['id'] ?? 0);
$cek = mysqli_query($koneksi, "SELECT * FROM produk WHERE id=$id");
$produk = mysqli_fetch_assoc($cek);
if (!$produk) { header("Location: dashboard.php"); exit; }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $kg = (float)($_POST['jumlah_kilo'] ?? 0);
  if ($kg <= 0) {
    header("Location: beli.php?id=$id&pesan=Jumlah kilo harus diisi"); exit;
  }

  // Ambil stok terbaru (biar akurat)
  $cek2 = mysqli_query($koneksi, "SELECT stok_kilo, harga_per_kilo FROM produk WHERE id=$id");
  $p2 = mysqli_fetch_assoc($cek2);
  $stok = (float)$p2['stok_kilo'];
  $harga = (int)$p2['harga_per_kilo'];

  if ($kg > $stok) {
    header("Location: beli.php?id=$id&pesan=Stok tidak cukup. Stok tersedia: $stok Kg"); exit;
  }

  $total = (int)round($harga * $kg);
  $user_id = (int)$_SESSION['user']['id'];

  // mulai transaksi biar aman
  mysqli_begin_transaction($koneksi);

  try {
    // 1) simpan pesanan
    $stmt = mysqli_prepare($koneksi,
      "INSERT INTO pesanan (user_id, produk_id, jumlah_kilo, harga_per_kilo, total_harga, status_pesanan)
       VALUES (?,?,?,?,?,'menunggu')"
    );
    mysqli_stmt_bind_param($stmt, "iiddi", $user_id, $id, $kg, $harga, $total);
    mysqli_stmt_execute($stmt);

    $pesanan_id = mysqli_insert_id($koneksi);

    // 2) kurangi stok
    $stmt2 = mysqli_prepare($koneksi,
      "UPDATE produk SET stok_kilo = stok_kilo - ? WHERE id=?"
    );
    mysqli_stmt_bind_param($stmt2, "di", $kg, $id);
    mysqli_stmt_execute($stmt2);

    mysqli_commit($koneksi);

    header("Location: bayar.php?pesanan_id=$pesanan_id&pesan=Pesanan dibuat. Silakan bayar");
    exit;

  } catch (Exception $e) {
    mysqli_rollback($koneksi);
    header("Location: beli.php?id=$id&pesan=Terjadi error saat memproses pesanan");
    exit;
  }
}

$judul = "Beli - " . $produk['nama_produk'];
$css = "../assets/css/pelanggan.css";
include __DIR__ . "/../includes/header.php";
include __DIR__ . "/../includes/menu.php";
?>
<div class="container">
  <div class="card">
    <div class="card-title">Beli: <?= htmlspecialchars($produk['nama_produk']) ?></div>

    <?php if (!empty($_GET['pesan'])): ?>
      <div class="alert"><?= htmlspecialchars($_GET['pesan']) ?></div>
    <?php endif; ?>

    <div class="muted"><?= htmlspecialchars($produk['deskripsi']) ?></div>
    <div class="price mt"><?= rupiah($produk['harga_per_kilo']) ?> / Kg</div>
    <div class="muted small">Stok tersedia: <?= htmlspecialchars($produk['stok_kilo']) ?> Kg</div>

    <form method="POST" class="mt">
      <label>Jumlah (Kg)</label>
      <input type="number" step="0.01" name="jumlah_kilo" placeholder="contoh: 1 atau 2.5" required>
      <button class="btn" type="submit">Buat Pesanan</button>
    </form>

    <div class="note">Stok akan otomatis berkurang setelah pesanan dibuat.</div>
  </div>
</div>
<?php include __DIR__ . "/../includes/footer.php"; ?>
