<?php
require_once __DIR__ . "/../config/koneksi.php";
harus_pembeli();

$id = (int)($_GET['id'] ?? 0);
$user_id = (int)$_SESSION['user']['id'];

// hanya bisa selesai kalau statusnya dikirim
mysqli_query($koneksi,
  "UPDATE pesanan
   SET status_pesanan='selesai'
   WHERE id=$id AND user_id=$user_id AND status_pesanan='dikirim'"
);

header("Location: pesanan_saya.php?pesan=Pesanan sudah selesai. Terima kasih!");
exit;
