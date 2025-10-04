<?php
require_once __DIR__ . '/../config/auth.php';
require_admin();
$base = rtrim((require __DIR__ . '/../config/config.php')['app']['base_url'], '/');
$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';
$role = $_POST['role'] ?? 'student';
$dept = $_POST['department_id'] !== '' ? (int)$_POST['department_id'] : null;
if ($name && $email && $password) {
  $hash = password_hash($password, PASSWORD_BCRYPT);
  execute('INSERT INTO users (name,email,password_hash,role,department_id) VALUES (?,?,?,?,?)',[$name,$email,$hash,$role,$dept]);
}
header('Location: ' . $base . '/index.php?page=admin#users');
