<?php
require_once __DIR__ . '/../config/auth.php';
require_admin();
$base = rtrim((require __DIR__ . '/../config/config.php')['app']['base_url'], '/');
$id = (int)($_POST['id'] ?? 0);
$name = trim($_POST['name'] ?? '');
$serial = trim($_POST['serial_number'] ?? '');
$category = trim($_POST['category'] ?? '');
$dept = (int)($_POST['department_id'] ?? 0);
$status = $_POST['status'] ?? 'available';
if ($id && $name && $serial && $category && $dept) {
  execute('UPDATE assets SET name=?, serial_number=?, category=?, department_id=?, status=? WHERE id=?',[$name,$serial,$category,$dept,$status,$id]);
  execute('INSERT INTO transactions (asset_id,user_id,action,notes) VALUES (?,?,?,?)',[$id,current_user()['id'],'update','Asset updated']);
}
header('Location: ' . $base . '/index.php?page=admin#assets');
