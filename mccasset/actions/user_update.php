<?php
require_once __DIR__ . '/../config/auth.php';
require_admin();
$base = rtrim((require __DIR__ . '/../config/config.php')['app']['base_url'], '/');
$id = (int)($_POST['id'] ?? 0);
$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$role = $_POST['role'] ?? 'student';
$dept = $_POST['department_id'] !== '' ? (int)$_POST['department_id'] : null;
if ($id && $name && $email) {
  execute('UPDATE users SET name=?, email=?, role=?, department_id=? WHERE id=?',[$name,$email,$role,$dept,$id]);
}
header('Location: ' . $base . '/index.php?page=admin#users');
