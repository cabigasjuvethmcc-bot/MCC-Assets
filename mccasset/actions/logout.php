<?php
require_once __DIR__ . '/../config/auth.php';
logout();
$base = rtrim((require __DIR__ . '/../config/config.php')['app']['base_url'], '/');
header('Location: ' . $base . '/index.php?page=login');
