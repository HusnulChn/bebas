<?php
require_once __DIR__ . "/../config/koneksi.php";
harus_admin();

$id = (int)($_GET['id'] ?? 0);
mysqli_query($koneksi, "DELETE FROM produk WHERE id=$id");
header("Location: produk.php?pesan=Produk berhasil dihapus");
exit;
