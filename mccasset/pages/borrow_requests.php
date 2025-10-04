<?php
$u = current_user();
$isAdmin = ($u['role'] ?? '') === 'admin';
if ($isAdmin) {
  $reqs = query_all('SELECT br.*, a.name asset_name, d.code dept, u.name user_name FROM borrow_requests br JOIN assets a ON a.id=br.asset_id JOIN departments d ON d.id=a.department_id JOIN users u ON u.id=br.user_id ORDER BY br.id DESC');
} else {
  $reqs = query_all('SELECT br.*, a.name asset_name, d.code dept FROM borrow_requests br JOIN assets a ON a.id=br.asset_id JOIN departments d ON d.id=a.department_id WHERE br.user_id=? ORDER BY br.id DESC',[ $u['id'] ]);
}
?>
<div class="card">
  <h3>Borrow Requests</h3>
  <table class="table" id="reqTable">
    <thead>
      <tr>
        <th>Asset</th><th>Department</th><th>Start</th><th>End</th><th>Status</th><?php if ($isAdmin): ?><th>User</th><th>Actions</th><?php endif; ?>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($reqs as $r): ?>
        <tr>
          <td><?= htmlspecialchars($r['asset_name']) ?></td>
          <td><?= htmlspecialchars($r['dept']) ?></td>
          <td><?= htmlspecialchars($r['start_date']) ?></td>
          <td><?= htmlspecialchars($r['end_date']) ?></td>
          <td><span class="badge <?= htmlspecialchars($r['status']) ?>"><?= htmlspecialchars($r['status']) ?></span></td>
          <?php if ($isAdmin): ?>
            <td><?= htmlspecialchars($r['user_name']) ?></td>
            <td>
              <?php if ($r['status']==='pending'): ?>
                <a class="btn" href="index.php?action=request_approve&id=<?= (int)$r['id'] ?>" onclick="return confirmAction('Approve this request?')">Approve</a>
                <a class="btn-red btn" href="index.php?action=request_deny&id=<?= (int)$r['id'] ?>" onclick="return confirmAction('Deny this request?')">Deny</a>
              <?php elseif ($r['status']==='approved'): ?>
                <a class="btn-blue btn" href="index.php?action=request_return&id=<?= (int)$r['id'] ?>" onclick="return confirmAction('Mark as returned?')">Mark Returned</a>
              <?php endif; ?>
            </td>
          <?php endif; ?>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
