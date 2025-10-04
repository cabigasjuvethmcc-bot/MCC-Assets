<?php
$top = query_all("SELECT a.name, COUNT(*) cnt FROM borrow_requests br JOIN assets a ON a.id=br.asset_id WHERE br.status IN ('approved','returned') GROUP BY a.id ORDER BY cnt DESC LIMIT 10");
date_default_timezone_set('UTC');
$monthly = query_all("SELECT DATE_FORMAT(created_at,'%Y-%m') ym, COUNT(*) cnt FROM borrow_requests GROUP BY ym ORDER BY ym DESC LIMIT 12");
$damage = query_one("SELECT COUNT(*) c FROM assets WHERE status IN ('damaged','missing')")['c'] ?? 0;
?>
<div class="grid">
  <div class="card">
    <h3>Most Borrowed Items</h3>
    <table class="table"><thead><tr><th>Asset</th><th>Times</th></tr></thead>
      <tbody>
      <?php foreach ($top as $t): ?>
        <tr><td><?= htmlspecialchars($t['name']) ?></td><td><?= (int)$t['cnt'] ?></td></tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
  <div class="card">
    <h3>Damaged/Missing Assets</h3>
    <div style="font-size:28px;font-weight:700;"><?= (int)$damage ?></div>
  </div>
  <div class="card">
    <h3>Monthly Usage (Requests)</h3>
    <table class="table"><thead><tr><th>Month</th><th>Requests</th></tr></thead>
      <tbody>
      <?php foreach ($monthly as $m): ?>
        <tr><td><?= htmlspecialchars($m['ym']) ?></td><td><?= (int)$m['cnt'] ?></td></tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
