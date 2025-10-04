<?php
require_once __DIR__ . '/../config/auth.php';
require_admin();
$base = rtrim((require __DIR__ . '/../config/config.php')['app']['base_url'], '/');
$id = (int)($_GET['id'] ?? 0);
if ($id) {
  execute('DELETE FROM assets WHERE id=?',[$id],'i');
}
header('Location: ' . $base . '/index.php?page=admin#assets');
