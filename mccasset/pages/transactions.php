<?php
$rows = query_all('SELECT t.*, a.name asset_name, u.name user_name FROM transactions t JOIN assets a ON a.id=t.asset_id LEFT JOIN users u ON u.id=t.user_id ORDER BY t.id DESC LIMIT 200');
?>
<div class="card">
  <h3>Transactions</h3>
  <table class="table" id="txTable">
    <thead><tr><th>Time</th><th>Asset</th><th>User</th><th>Action</th><th>Notes</th></tr></thead>
    <tbody>
      <?php foreach ($rows as $row): ?>
        <tr>
          <td><?= htmlspecialchars($row['created_at']) ?></td>
          <td><?= htmlspecialchars($row['asset_name']) ?></td>
          <td><?= htmlspecialchars($row['user_name'] ?? '') ?></td>
          <td><?= htmlspecialchars($row['action']) ?></td>
          <td><?= htmlspecialchars($row['notes'] ?? '') ?></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
