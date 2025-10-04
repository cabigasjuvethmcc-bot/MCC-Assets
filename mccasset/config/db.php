<?php
$config = require __DIR__ . '/config.php';

$mysqli = new mysqli(
    $config['db']['host'],
    $config['db']['user'],
    $config['db']['pass'],
    $config['db']['name'],
    $config['db']['port']
);

if ($mysqli->connect_errno) {
    http_response_code(500);
    die('Database connection failed: ' . $mysqli->connect_error);
}

$mysqli->set_charset($config['db']['charset']);

function db() {
    global $mysqli; return $mysqli;
}

function query_all($sql, $params = [], $types = '') {
    $stmt = db()->prepare($sql);
    if (!$stmt) { throw new Exception(db()->error); }
    if (!empty($params)) { $stmt->bind_param($types ?: str_repeat('s', count($params)), ...$params); }
    $stmt->execute();
    $res = $stmt->get_result();
    $rows = $res ? $res->fetch_all(MYSQLI_ASSOC) : [];
    $stmt->close();
    return $rows;
}

function query_one($sql, $params = [], $types = '') {
    $rows = query_all($sql, $params, $types);
    return $rows[0] ?? null;
}

function execute($sql, $params = [], $types = '') {
    $stmt = db()->prepare($sql);
    if (!$stmt) { throw new Exception(db()->error); }
    if (!empty($params)) { $stmt->bind_param($types ?: str_repeat('s', count($params)), ...$params); }
    $ok = $stmt->execute();
    $id = $stmt->insert_id;
    $stmt->close();
    return [$ok, $id];
}
