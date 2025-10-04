<?php $base = rtrim((require __DIR__ . '/../config/config.php')['app']['base_url'], '/'); ?>
<aside class="sidebar">
  <div class="brand">MCC ASSETS</div>
  <nav>
    <a href="<?= $base ?>/index.php?page=dashboard" class="nav-item">🏠 Dashboard</a>
    <a href="<?= $base ?>/index.php?page=assets" class="nav-item">📦 Assets</a>
    <a href="<?= $base ?>/index.php?page=borrow_requests" class="nav-item">📝 Borrow Requests</a>
    <a href="<?= $base ?>/index.php?page=transactions" class="nav-item">🔁 Transactions</a>
    <a href="<?= $base ?>/index.php?page=reports" class="nav-item">📊 Reports</a>
    <a href="<?= $base ?>/index.php?page=admin" class="nav-item">⚙️ Admin</a>
  </nav>
</aside>
