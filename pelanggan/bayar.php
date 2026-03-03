<?php
require_once __DIR__ . "/../config/koneksi.php";
harus_pembeli();

$pesanan_id = (int)($_GET['pesanan_id'] ?? 0);
$user_id = (int)$_SESSION['user']['id'];

$q = "
SELECT ps.*, pr.nama_produk
FROM pesanan ps
JOIN produk pr ON pr.id = ps.produk_id
WHERE ps.id=? AND ps.user_id=?
LIMIT 1
";
$stmt = mysqli_prepare($koneksi, $q);
mysqli_stmt_bind_param($stmt, "ii", $pesanan_id, $user_id);
mysqli_stmt_execute($stmt);
$res = mysqli_stmt_get_result($stmt);
$ps = mysqli_fetch_assoc($res);

if (!$ps) { header("Location: pesanan_saya.php?pesan=Pesanan tidak ditemukan"); exit; }

$cekBayar = mysqli_query($koneksi, "SELECT * FROM pembayaran WHERE pesanan_id=$pesanan_id LIMIT 1");
$bayar = mysqli_fetch_assoc($cekBayar);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $nominal = (int)($_POST['nominal_bayar'] ?? 0);
  if ($nominal <= 0) {
    header("Location: bayar.php?pesanan_id=$pesanan_id&pesan=Nominal wajib diisi"); exit;
  }

  $status = 'menunggu';
  if ($nominal >= (int)$ps['total_harga']) $status = 'lunas';
  else $status = 'kurang';

  if ($bayar) {
    $st2 = mysqli_prepare($koneksi, "UPDATE pembayaran SET nominal_bayar=?, status_bayar=? WHERE pesanan_id=?");
    mysqli_stmt_bind_param($st2, "isi", $nominal, $status, $pesanan_id);
    mysqli_stmt_execute($st2);
  } else {
    $st2 = mysqli_prepare($koneksi, "INSERT INTO pembayaran (pesanan_id, nominal_bayar, status_bayar) VALUES (?,?,?)");
    mysqli_stmt_bind_param($st2, "iis", $pesanan_id, $nominal, $status);
    mysqli_stmt_execute($st2);
  }

  header("Location: pesanan_saya.php?pesan=Pembayaran tersimpan (status: $status)"); exit;
}

$judul = "Bayar";
$css = "../assets/css/pelanggan.css";
include __DIR__ . "/../includes/header.php";
include __DIR__ . "/../includes/menu.php";
?>
<div class="container">
  <?php if (!empty($_GET['pesan'])): ?>
    <div class="alert ok"><?= htmlspecialchars($_GET['pesan']) ?></div>
  <?php endif; ?>

  <div class="card">
    <div class="card-title">Pembayaran</div>

    <div class="row">
      <div><b>Produk:</b> <?= htmlspecialchars($ps['nama_produk']) ?></div>
      <div><b>Jumlah:</b> <?= htmlspecialchars($ps['jumlah_kilo']) ?> Kg</div>
      <div><b>Total:</b> <?= rupiah($ps['total_harga']) ?></div>
    </div>

    <form method="POST" class="mt">
      <label>Nominal Bayar</label>
      <input type="number" name="nominal_bayar" value="<?= $bayar ? (int)$bayar['nominal_bayar'] : '' ?>" required>
      <button class="btn" type="submit">Simpan Pembayaran</button>
    </form>

    <div class="note">
      Jika nominal >= total, status otomatis <b>lunas</b>. Kalau kurang, status <b>kurang</b>.
    </div>
  </div>
</div>
<?php include __DIR__ . "/../includes/footer.php"; ?>
