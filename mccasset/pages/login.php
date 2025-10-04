<?php if (current_user()) { header('Location: index.php?page=dashboard'); exit; } ?>
<div class="card" style="max-width:420px;margin:40px auto;">
  <h2>Login</h2>
  <?php if (!empty($_GET['error'])): ?><div class="card" style="background:#fee2e2;color:#991b1b;">Invalid credentials</div><?php endif; ?>
  <form method="post" action="index.php?action=login">
    <label>Email</label>
    <input class="input" type="email" name="email" required>
    <label style="margin-top:8px;display:block;">Password</label>
    <input class="input" type="password" name="password" required>
    <div style="margin-top:12px;display:flex;gap:8px;justify-content:flex-end;">
      <button class="btn" type="submit">Login</button>
    </div>
  </form>
  <p style="margin-top:12px;color:#6b7280;font-size:14px;">Default admin: admin@example.com / admin123</p>
</div>
