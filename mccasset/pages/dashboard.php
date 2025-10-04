<?php
$totals = [
  'assets' => query_one('SELECT COUNT(*) c FROM assets')['c'] ?? 0,
  'borrowed' => query_one("SELECT COUNT(*) c FROM assets WHERE status='borrowed'")['c'] ?? 0,
  'pending' => query_one("SELECT COUNT(*) c FROM borrow_requests WHERE status='pending'")['c'] ?? 0,
];
$recent = query_all('SELECT t.*, a.name asset_name FROM transactions t JOIN assets a ON a.id=t.asset_id ORDER BY t.id DESC LIMIT 10');
?>
<div class="grid">
  <div class="card"><h3>Total Assets</h3><div style="font-size:28px; font-weight:700;"><?= $totals['assets'] ?></div></div>
  <div class="card"><h3>Borrowed</h3><div style="font-size:28px; font-weight:700;"><?= $totals['borrowed'] ?></div></div>
  <div class="card"><h3>Pending Requests</h3><div style="font-size:28px; font-weight:700;"><?= $totals['pending'] ?></div></div>
</div>
<div class="card">
  <h3>Recent Activity</h3>
  <table class="table" id="recentTable">
    <thead><tr><th onclick="sortTable('recentTable',0)">Time</th><th onclick="sortTable('recentTable',1)">Asset</th><th>Action</th><th>Notes</th></tr></thead>
    <tbody>
      <?php foreach ($recent as $row): ?>
        <tr>
          <td><?= htmlspecialchars($row['created_at']) ?></td>
          <td><?= htmlspecialchars($row['asset_name']) ?></td>
          <td><?= htmlspecialchars($row['action']) ?></td>
          <td><?= htmlspecialchars($row['notes'] ?? '') ?></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
