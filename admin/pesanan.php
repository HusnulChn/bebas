<?php
require_once __DIR__ . "/../config/koneksi.php";
harus_admin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $id = (int)($_POST['id'] ?? 0);
  $status = $_POST['status_pesanan'] ?? 'menunggu';

  // Admin hanya boleh set 3 status ini
  $allowed = ['menunggu','diproses','dikirim'];

  if (in_array($status, $allowed, true)) {
    $stmt = mysqli_prepare($koneksi, "UPDATE pesanan SET status_pesanan=? WHERE id=?");
    mysqli_stmt_bind_param($stmt, "si", $status, $id);
    mysqli_stmt_execute($stmt);
  }
  header("Location: pesanan.php?pesan=Status pesanan diperbarui");
  exit;
}

$judul = "Admin - Pesanan";
$css = "../assets/css/admin.css";
include __DIR__ . "/../includes/header.php";
include __DIR__ . "/../includes/menu.php";

$q = "
SELECT ps.*, u.nama AS nama_user, pr.nama_produk,
  COALESCE(pb.nominal_bayar, 0) AS nominal_bayar,
  COALESCE(pb.status_bayar, 'menunggu') AS status_bayar
FROM pesanan ps
JOIN users u ON u.id = ps.user_id
JOIN produk pr ON pr.id = ps.produk_id
LEFT JOIN pembayaran pb ON pb.pesanan_id = ps.id
ORDER BY ps.id DESC
";
$rows = mysqli_query($koneksi, $q);
?>
<div class="container">
  <?php if (!empty($_GET['pesan'])): ?>
    <div class="alert ok"><?= htmlspecialchars($_GET['pesan']) ?></div>
  <?php endif; ?>

  <div class="card">
    <div class="card-title">Daftar Pesanan</div>
    <div class="table-wrap">
      <table>
        <thead>
          <tr>
            <th>Tanggal</th>
            <th>Pembeli</th>
            <th>Produk</th>
            <th>Kg</th>
            <th>Total</th>
            <th>Bayar</th>
            <th>Status Bayar</th>
            <th>Status Pesanan</th>
            <th style="width:220px;">Aksi Admin</th>
          </tr>
        </thead>
        <tbody>
          <?php while($r = mysqli_fetch_assoc($rows)): ?>
            <tr>
              <td><?= date('d-m-Y H:i', strtotime($r['tanggal_pesan'])) ?></td>
              <td><?= htmlspecialchars($r['nama_user']) ?></td>
              <td><?= htmlspecialchars($r['nama_produk']) ?></td>
              <td><?= htmlspecialchars($r['jumlah_kilo']) ?></td>
              <td><?= rupiah($r['total_harga']) ?></td>
              <td><?= rupiah($r['nominal_bayar']) ?></td>
              <td><span class="badge"><?= htmlspecialchars($r['status_bayar']) ?></span></td>
              <td><span class="badge"><?= htmlspecialchars($r['status_pesanan']) ?></span></td>

              <td>
                <?php if ($r['status_pesanan'] === 'selesai'): ?>
                  <span class="muted small">Selesai (oleh pembeli)</span>
                <?php else: ?>
                  <form method="POST" class="inline">
                    <input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
                    <select name="status_pesanan">
                      <?php foreach(['menunggu','diproses','dikirim'] as $st): ?>
                        <option value="<?= $st ?>" <?= $r['status_pesanan']===$st?'selected':'' ?>>
                          <?= $st ?>
                        </option>
                      <?php endforeach; ?>
                    </select>
                    <button class="btn btn-ghost" type="submit">Update</button>
                  </form>
                <?php endif; ?>
              </td>
            </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    </div>

    <div class="note">
      Admin hanya mengubah status sampai <b>dikirim</b>. Setelah pembeli klik <b>Sudah diterima</b>, status otomatis menjadi <b>selesai</b>.
    </div>
  </div>
</div>
<?php include __DIR__ . "/../includes/footer.php"; ?>
