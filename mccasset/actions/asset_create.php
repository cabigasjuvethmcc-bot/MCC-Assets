<?php
require_once __DIR__ . '/../config/auth.php';
require_admin();
$base = rtrim((require __DIR__ . '/../config/config.php')['app']['base_url'], '/');
$name = trim($_POST['name'] ?? '');
$serial = trim($_POST['serial_number'] ?? '');
$category = trim($_POST['category'] ?? '');
$dept = (int)($_POST['department_id'] ?? 0);
$status = $_POST['status'] ?? 'available';
if ($name && $serial && $category && $dept) {
  [$ok,$id] = execute('INSERT INTO assets (name,serial_number,category,department_id,status) VALUES (?,?,?,?,?)',[$name,$serial,$category,$dept,$status]);
  if ($ok) { execute('INSERT INTO transactions (asset_id,user_id,action,notes) VALUES (?,?,?,?)',[$id,current_user()['id'],'add','Asset created']); }
}
header('Location: ' . $base . '/index.php?page=admin#assets');
