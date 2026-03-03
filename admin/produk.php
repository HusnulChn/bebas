<?php
require_once __DIR__."/../config/koneksi.php";
harus_admin();

if ($_SERVER['REQUEST_METHOD']==='POST'){
  $nama  = trim($_POST['nama_produk'] ?? '');
  $harga = (int)($_POST['harga_per_kilo'] ?? 0);
  $stok  = (float)($_POST['stok_kilo'] ?? 0);
  $desk  = trim($_POST['deskripsi'] ?? '');

  $gambar = '';
  if (!empty($_FILES['gambar']['name'])){
    $ext = strtolower(pathinfo($_FILES['gambar']['name'], PATHINFO_EXTENSION));
    $allowed = ['jpg','jpeg','png','webp'];
    if (!in_array($ext, $allowed)) {
      header("Location: produk.php?pesan=Format gambar harus jpg/jpeg/png/webp"); exit;
    }

    $gambar = 'produk_'.time().'.'.$ext;
    $tujuan = __DIR__ . "/../assets/img/produk/" . $gambar;
    move_uploaded_file($_FILES['gambar']['tmp_name'], $tujuan);
  }

  if ($nama !== '' && $harga > 0) {
    $stmt = mysqli_prepare($koneksi,
      "INSERT INTO produk (nama_produk, harga_per_kilo, stok_kilo, deskripsi, gambar)
       VALUES (?,?,?,?,?)"
    );
    mysqli_stmt_bind_param($stmt, "sidss", $nama, $harga, $stok, $desk, $gambar);
    mysqli_stmt_execute($stmt);
    header("Location: produk.php?pesan=Produk ditambah"); exit;
  } else {
    header("Location: produk.php?pesan=Nama & harga wajib"); exit;
  }
}

$judul = "Admin - Produk";
$css = "../assets/css/admin.css";
include __DIR__."/../includes/header.php";
include __DIR__."/../includes/menu.php";

$rows = mysqli_query($koneksi, "SELECT * FROM produk ORDER BY id DESC");
?>

<div class="container">
  <?php if (!empty($_GET['pesan'])): ?>
    <div class="alert ok"><?= htmlspecialchars($_GET['pesan']) ?></div>
  <?php endif; ?>

  <div class="card">
    <div class="card-title">Tambah Produk</div>

    <form method="POST" enctype="multipart/form-data" class="form-grid">
      <div>
        <label>Nama Produk</label>
        <input name="nama_produk" required>
      </div>

      <div>
        <label>Harga / Kg</label>
        <input type="number" name="harga_per_kilo" required>
      </div>

      <div>
        <label>Stok (Kg)</label>
        <input type="number" step="0.01" name="stok_kilo" value="0">
      </div>

      <div class="full">
        <label>Deskripsi</label>
        <textarea name="deskripsi" rows="3"></textarea>
      </div>

      <div class="full">
        <label>Foto Produk</label>
        <input type="file" name="gambar" accept="image/*">
        <div class="note">Jika kosong, produk tetap tersimpan tanpa gambar.</div>
      </div>

      <div class="full">
        <button class="btn" type="submit">Simpan</button>
      </div>
    </form>
  </div>

  <div class="card mt">
    <div class="card-title">Daftar Produk</div>
    <div class="table-wrap">
      <table>
        <thead>
          <tr>
            <th>Foto</th>
            <th>Nama</th>
            <th>Harga/Kg</th>
            <th>Stok</th>
          </tr>
        </thead>
        <tbody>
          <?php while($p = mysqli_fetch_assoc($rows)): ?>
            <tr>
              <td style="width:90px;">
                <?php if(!empty($p['gambar'])): ?>
                  <img src="../assets/img/produk/<?= htmlspecialchars($p['gambar']) ?>" style="width:70px;height:50px;object-fit:cover;border-radius:10px;border:1px solid #e6d3c2;">
                <?php else: ?>
                  <span class="muted small">-</span>
                <?php endif; ?>
              </td>
              <td><?= htmlspecialchars($p['nama_produk']) ?></td>
              <td><?= rupiah($p['harga_per_kilo']) ?></td>
              <td><?= htmlspecialchars($p['stok_kilo']) ?> Kg</td>
            </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    </div>
  </div>

</div>

<?php include __DIR__."/../includes/footer.php"; ?>
