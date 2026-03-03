<?php
require_once __DIR__ . "/../config/koneksi.php";
harus_pembeli();

$judul = "Pesanan Saya";
$css = "../assets/css/pelanggan.css";
include __DIR__ . "/../includes/header.php";
include __DIR__ . "/../includes/menu.php";

$user_id = (int)$_SESSION['user']['id'];

$q = "
SELECT ps.*, pr.nama_produk,
  COALESCE(pb.nominal_bayar,0) AS nominal_bayar,
  COALESCE(pb.status_bayar,'menunggu') AS status_bayar
FROM pesanan ps
JOIN produk pr ON pr.id = ps.produk_id
LEFT JOIN pembayaran pb ON pb.pesanan_id = ps.id
WHERE ps.user_id = $user_id
ORDER BY ps.id DESC
";
$rows = mysqli_query($koneksi, $q);
?>
<div class="container">
  <?php if (!empty($_GET['pesan'])): ?>
    <div class="alert ok"><?= htmlspecialchars($_GET['pesan']) ?></div>
  <?php endif; ?>

  <div class="card">
    <div class="card-title">Riwayat Pesanan</div>

    <div class="table-wrap">
      <table>
        <thead>
          <tr>
            <th>Tanggal</th>
            <th>Produk</th>
            <th>Kg</th>
            <th>Total</th>
            <th>Bayar</th>
            <th>Status Bayar</th>
            <th>Status Pesanan</th>
            <th style="width:220px;">Aksi</th>
          </tr>
        </thead>

        <tbody>
          <?php while($r = mysqli_fetch_assoc($rows)): ?>
            <?php
              $statusBayar = $r['status_bayar'];       // menunggu / lunas
              $statusPesan = $r['status_pesanan'];     // menunggu / diproses / dikirim / selesai
              $sudahBayar  = ($statusBayar === 'lunas');
            ?>
            <tr>
              <td><?= date('d-m-Y H:i', strtotime($r['tanggal_pesan'])) ?></td>
              <td><?= htmlspecialchars($r['nama_produk']) ?></td>
              <td><?= htmlspecialchars($r['jumlah_kilo']) ?></td>
              <td><?= rupiah($r['total_harga']) ?></td>
              <td><?= rupiah($r['nominal_bayar']) ?></td>
              <td><span class="badge"><?= htmlspecialchars($statusBayar) ?></span></td>
              <td><span class="badge"><?= htmlspecialchars($statusPesan) ?></span></td>

              <td class="actions">
                <?php if(!$sudahBayar): ?>
                  <!-- BELUM BAYAR: tombol bayar -->
                  <a class="btn btn-ghost" href="bayar.php?pesanan_id=<?= (int)$r['id'] ?>">Bayar</a>

                <?php else: ?>
                  <!-- SUDAH BAYAR: tidak ada tombol bayar -->
                  <span class="muted small">Sudah dibayar ✅</span>
                <?php endif; ?>

                <?php if($sudahBayar && $statusPesan === 'dikirim'): ?>
                  <!-- SUDAH BAYAR + DIKIRIM: tombol sudah diterima -->
                  <a class="btn" href="terima.php?id=<?= (int)$r['id'] ?>"
                     onclick="return confirm('Yakin pesanan sudah diterima?')">
                    Sudah diterima
                  </a>
                <?php endif; ?>

                <?php if($statusPesan === 'selesai'): ?>
                  <span class="muted small">Selesai ☕</span>
                <?php endif; ?>
              </td>
            </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    </div>

    <div class="note">
      Jika pembayaran <b>lunas</b>, tombol <b>Bayar</b> tidak akan muncul lagi. Tombol <b>Sudah diterima</b> hanya muncul saat status pesanan <b>dikirim</b>.
    </div>
  </div>
</div>

<?php include __DIR__ . "/../includes/footer.php"; ?>
