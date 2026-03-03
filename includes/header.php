<?php
// Pastikan file ini dipanggil setelah koneksi.php
$judul = $judul ?? "Penjualan Kopi Pagar Alam";
$css   = $css ?? "../assets/css/pelanggan.css";
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <link rel="stylesheet" href="<?= htmlspecialchars($css) ?>">
  <title><?= htmlspecialchars($judul) ?></title>
</head>
<body>
