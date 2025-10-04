<?php
$deptId = (current_user()['department_id'] ?? null);
$assets = query_all('SELECT a.*, d.code dept FROM assets a JOIN departments d ON d.id=a.department_id ORDER BY a.name');
?>
<div class="card">
  <div class="toolbar">
    <input id="assetSearch" class="input search" placeholder="Search assets..." oninput="filterTable('assetSearch','assetsTable')">
    <?php if ((current_user()['role'] ?? '') === 'admin'): ?>
      <a class="btn" href="index.php?page=admin#assets">+ Add Asset</a>
    <?php endif; ?>
  </div>
  <table class="table" id="assetsTable">
    <thead>
      <tr>
        <th onclick="sortTable('assetsTable',0)">Name</th>
        <th onclick="sortTable('assetsTable',1)">Serial</th>
        <th onclick="sortTable('assetsTable',2)">Category</th>
        <th onclick="sortTable('assetsTable',3)">Department</th>
        <th>Status</th>
        <th>Actions</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($assets as $a): ?>
        <tr>
          <td><?= htmlspecialchars($a['name']) ?></td>
          <td><?= htmlspecialchars($a['serial_number']) ?></td>
          <td><?= htmlspecialchars($a['category']) ?></td>
          <td><?= htmlspecialchars($a['dept']) ?></td>
          <td><span class="badge <?= htmlspecialchars($a['status']) ?>"><?= htmlspecialchars($a['status']) ?></span></td>
          <td class="table-actions">
            <?php if ($a['status'] === 'available'): ?>
              <form style="display:inline" method="post" action="index.php?action=borrow_submit" onsubmit="return confirmAction('Submit borrow request?')">
                <input type="hidden" name="asset_id" value="<?= (int)$a['id'] ?>">
                <input type="date" name="start_date" required>
                <input type="date" name="end_date" required>
                <button class="btn-blue btn" type="submit">Request</button>
              </form>
            <?php endif; ?>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
