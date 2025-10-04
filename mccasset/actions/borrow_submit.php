<?php
require_once __DIR__ . '/../config/auth.php';
require_login();
$base = rtrim((require __DIR__ . '/../config/config.php')['app']['base_url'], '/');
$asset_id = (int)($_POST['asset_id'] ?? 0);
$start = $_POST['start_date'] ?? '';
$end = $_POST['end_date'] ?? '';
if ($asset_id && $start && $end) {
  [$ok,$reqId] = execute('INSERT INTO borrow_requests (asset_id,user_id,start_date,end_date,status) VALUES (?,?,?,?,' . "'pending'" . ')',[$asset_id,current_user()['id'],$start,$end]);
  if ($ok) { execute('INSERT INTO transactions (asset_id,user_id,action,notes) VALUES (?,?,?,?)',[$asset_id,current_user()['id'],'borrow','Borrow request submitted']); }
}
header('Location: ' . $base . '/index.php?page=borrow_requests');
