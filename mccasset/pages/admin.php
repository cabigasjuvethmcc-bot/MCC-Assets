<?php require_admin(); ?>
<?php $depts = query_all('SELECT * FROM departments ORDER BY code'); $assets = query_all('SELECT * FROM assets ORDER BY id DESC'); ?>
<div class="card" id="assets">
  <h3>Assets - Manage</h3>
  <form method="post" action="index.php?action=asset_create" style="display:grid; grid-template-columns:repeat(6,1fr); gap:8px;">
    <input class="input" name="name" placeholder="Name" required>
    <input class="input" name="serial_number" placeholder="Serial" required>
    <input class="input" name="category" placeholder="Category" required>
    <select name="department_id" class="input" required>
      <option value="">Department</option>
      <?php foreach ($depts as $d): ?><option value="<?= (int)$d['id'] ?>"><?= htmlspecialchars($d['code']) ?></option><?php endforeach; ?>
    </select>
    <select name="status" class="input">
      <option value="available">available</option>
      <option value="maintenance">maintenance</option>
      <option value="damaged">damaged</option>
      <option value="missing">missing</option>
    </select>
    <button class="btn" type="submit">Add</button>
  </form>
  <table class="table" style="margin-top:12px;">
    <thead><tr><th>Name</th><th>Serial</th><th>Category</th><th>Dept</th><th>Status</th><th>Actions</th></tr></thead>
    <tbody>
      <?php foreach ($assets as $a): ?>
        <tr>
          <form method="post" action="index.php?action=asset_update">
            <td><input class="input" name="name" value="<?= htmlspecialchars($a['name']) ?>"></td>
            <td><input class="input" name="serial_number" value="<?= htmlspecialchars($a['serial_number']) ?>"></td>
            <td><input class="input" name="category" value="<?= htmlspecialchars($a['category']) ?>"></td>
            <td>
              <select name="department_id" class="input">
                <?php foreach ($depts as $d): ?>
                  <option value="<?= (int)$d['id'] ?>" <?= $d['id']==$a['department_id']?'selected':'' ?>><?= htmlspecialchars($d['code']) ?></option>
                <?php endforeach; ?>
              </select>
            </td>
            <td>
              <select name="status" class="input">
                <?php foreach (['available','borrowed','maintenance','damaged','missing'] as $s): ?>
                  <option value="<?= $s ?>" <?= $a['status']===$s?'selected':'' ?>><?= $s ?></option>
                <?php endforeach; ?>
              </select>
            </td>
            <td>
              <input type="hidden" name="id" value="<?= (int)$a['id'] ?>">
              <button class="btn" type="submit">Save</button>
              <a class="btn-red btn" href="index.php?action=asset_delete&id=<?= (int)$a['id'] ?>" onclick="return confirmAction('Delete asset?')">Delete</a>
            </td>
          </form>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
<?php $pending = query_all("SELECT br.*, a.name asset_name, u.name user_name FROM borrow_requests br JOIN assets a ON a.id=br.asset_id JOIN users u ON u.id=br.user_id WHERE br.status='pending' ORDER BY br.id DESC"); ?>
<div class="card" id="requests">
  <h3>Pending Requests</h3>
  <table class="table"><thead><tr><th>Asset</th><th>User</th><th>Start</th><th>End</th><th>Actions</th></tr></thead>
    <tbody>
      <?php foreach ($pending as $r): ?>
      <tr>
        <td><?= htmlspecialchars($r['asset_name']) ?></td>
        <td><?= htmlspecialchars($r['user_name']) ?></td>
        <td><?= htmlspecialchars($r['start_date']) ?></td>
        <td><?= htmlspecialchars($r['end_date']) ?></td>
        <td>
          <a class="btn" href="index.php?action=request_approve&id=<?= (int)$r['id'] ?>" onclick="return confirmAction('Approve?')">Approve</a>
          <a class="btn-red btn" href="index.php?action=request_deny&id=<?= (int)$r['id'] ?>" onclick="return confirmAction('Deny?')">Deny</a>
        </td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
<?php $users = query_all('SELECT u.*, d.code dept FROM users u LEFT JOIN departments d ON d.id=u.department_id ORDER BY u.id DESC'); ?>
<div class="card" id="users">
  <h3>Users - Manage</h3>
  <form method="post" action="index.php?action=user_create" style="display:grid; grid-template-columns:repeat(6,1fr); gap:8px;">
    <input class="input" name="name" placeholder="Full name" required>
    <input class="input" type="email" name="email" placeholder="Email" required>
    <input class="input" type="password" name="password" placeholder="Password" required>
    <select name="role" class="input">
      <option value="student">student</option>
      <option value="faculty">faculty</option>
      <option value="admin">admin</option>
    </select>
    <select name="department_id" class="input">
      <option value="">Department</option>
      <?php foreach ($depts as $d): ?><option value="<?= (int)$d['id'] ?>"><?= htmlspecialchars($d['code']) ?></option><?php endforeach; ?>
    </select>
    <button class="btn" type="submit">Add</button>
  </form>
  <table class="table" style="margin-top:12px;">
    <thead><tr><th>Name</th><th>Email</th><th>Role</th><th>Dept</th><th>Actions</th></tr></thead>
    <tbody>
      <?php foreach ($users as $u): ?>
        <tr>
          <form method="post" action="index.php?action=user_update">
            <td><input class="input" name="name" value="<?= htmlspecialchars($u['name']) ?>"></td>
            <td><input class="input" name="email" value="<?= htmlspecialchars($u['email']) ?>"></td>
            <td>
              <select name="role" class="input">
                <?php foreach (['student','faculty','admin'] as $r): ?>
                  <option value="<?= $r ?>" <?= $u['role']===$r?'selected':'' ?>><?= $r ?></option>
                <?php endforeach; ?>
              </select>
            </td>
            <td>
              <select name="department_id" class="input">
                <option value="">-</option>
                <?php foreach ($depts as $d): ?>
                  <option value="<?= (int)$d['id'] ?>" <?= ($u['department_id']==$d['id'])?'selected':'' ?>><?= htmlspecialchars($d['code']) ?></option>
                <?php endforeach; ?>
              </select>
            </td>
            <td>
              <input type="hidden" name="id" value="<?= (int)$u['id'] ?>">
              <button class="btn" type="submit">Save</button>
              <a class="btn-red btn" href="index.php?action=user_delete&id=<?= (int)$u['id'] ?>" onclick="return confirmAction('Delete user?')">Delete</a>
            </td>
          </form>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
