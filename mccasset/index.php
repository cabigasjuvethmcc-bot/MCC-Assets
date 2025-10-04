<?php
require_once __DIR__ . '/config/auth.php';

$page = $_GET['page'] ?? 'dashboard';
$action = $_GET['action'] ?? null;

// Actions routing
if ($action) {
  $file = __DIR__ . "/actions/{$action}.php";
  if (is_file($file)) { require $file; exit; }
}

$public_pages = ['login'];
if (!in_array($page, $public_pages)) { require_login(); }

// Header
include __DIR__ . '/templates/header.php';

// Page routing
$path = __DIR__ . "/pages/{$page}.php";
if (!is_file($path)) { echo '<div class="card">Page not found.</div>'; }
else { include $path; }

// Footer
include __DIR__ . '/templates/footer.php';
