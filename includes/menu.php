<?php
$user = $_SESSION['user'] ?? null;
?>
<div class="topbar">
  <div class="brand">
    <div class="brand-badge">☕</div>
    <div>
      <div class="brand-title">Kopi Pagar Alam</div>
      <div class="brand-sub">Penjualan per Kg</div>
    </div>
  </div>

  <?php if ($user): ?>
    <div class="userbox">
      <div class="user-name"><?= htmlspecialchars($user['nama']) ?></div>
      <div class="user-role"><?= htmlspecialchars(strtoupper($user['role'])) ?></div>
      <a class="btn btn-ghost" href="../auth/logout.php">Logout</a>
    </div>
  <?php endif; ?>
</div>

<?php if ($user): ?>
  <div class="nav">
    <?php if ($user['role'] === 'admin'): ?>
      <a href="dashboard.php">Dashboard</a>
      <a href="produk.php">Produk</a>
      <a href="pesanan.php">Pesanan</a>
    <?php else: ?>
      <a href="dashboard.php">Dashboard</a>
      <a href="pesanan_saya.php">Pesanan Saya</a>
    <?php endif; ?>
  </div>
<?php endif; ?>
