<?php
require_once __DIR__ . '/db.php';

if (session_status() === PHP_SESSION_NONE) { session_start(); }

function current_user() { return $_SESSION['user'] ?? null; }
function require_login() {
    if (!current_user()) { header('Location: index.php?page=login'); exit; }
}
function require_admin() {
    require_login();
    if ((current_user()['role'] ?? '') !== 'admin') { http_response_code(403); die('Forbidden'); }
}

function login($email, $password) {
    $user = query_one('SELECT * FROM users WHERE email = ?', [$email]);
    if ($user && password_verify($password, $user['password_hash'])) {
        $_SESSION['user'] = $user; return true;
    }
    return false;
}

function logout() { $_SESSION = []; session_destroy(); }

function ensure_default_admin() {
    $admin = query_one("SELECT id FROM users WHERE role='admin' LIMIT 1");
    if (!$admin) {
        $dept = query_one("SELECT id FROM departments WHERE code='SOT'");
        $hash = password_hash('admin123', PASSWORD_BCRYPT);
        execute('INSERT INTO users (name,email,password_hash,role,department_id) VALUES (?,?,?,?,?)',
            ['Administrator','admin@example.com',$hash,'admin',$dept['id'] ?? null]);
    }
}

ensure_default_admin();
