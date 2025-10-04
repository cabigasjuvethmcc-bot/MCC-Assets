<?php
$config = require __DIR__ . '/../config/config.php';
$base = rtrim($config['app']['base_url'], '/');
$user = current_user();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars($config['app']['name']) ?></title>
  <link rel="stylesheet" href="<?= $base ?>/public/css/style.css">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
  <script defer src="<?= $base ?>/public/js/app.js"></script>
</head>
<body>
<div class="layout">
  <?php include __DIR__ . '/sidebar.php'; ?>
  <main class="content">
    <header class="topbar">
      <h1 class="app-title"><?= htmlspecialchars($config['app']['name']) ?></h1>
      <div class="user-area">
        <?php if ($user): ?>
          <span>Hi, <?= htmlspecialchars($user['name']) ?> (<?= htmlspecialchars($user['role']) ?>)</span>
          <a class="btn btn-red" href="index.php?action=logout">Logout</a>
        <?php else: ?>
          <a class="btn" href="index.php?page=login">Login</a>
        <?php endif; ?>
      </div>
    </header>
    <section class="page">
