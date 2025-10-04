<?php
require_once __DIR__ . '/../config/auth.php';
require_admin();
$base = rtrim((require __DIR__ . '/../config/config.php')['app']['base_url'], '/');
$id = (int)($_GET['id'] ?? 0);
if ($id) {
  $req = query_one('SELECT * FROM borrow_requests WHERE id=?',[$id],'i');
  if ($req && $req['status']==='approved') {
    execute("UPDATE borrow_requests SET status='returned' WHERE id=?",[$id],'i');
    execute("UPDATE assets SET status='available' WHERE id=?",[$req['asset_id']],'i');
    execute('INSERT INTO transactions (asset_id,user_id,action,notes) VALUES (?,?,?,?)',[$req['asset_id'],$req['user_id'],'return','Asset returned']);
  }
}
header('Location: ' . $base . '/index.php?page=borrow_requests');
