<?php
require_once __DIR__ . '/../config/auth.php';
$base = rtrim((require __DIR__ . '/../config/config.php')['app']['base_url'], '/');
$email = $_POST['email'] ?? '';
$pass = $_POST['password'] ?? '';
if (login($email, $pass)) { header('Location: ' . $base . '/index.php?page=dashboard'); }
else { header('Location: ' . $base . '/index.php?page=login&error=1'); }
