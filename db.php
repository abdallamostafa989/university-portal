<?php

define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'csu_portal');

define('SEMESTER_FEE', 4500);

function db() {
    static $conn = null;
    if ($conn === null) {
        $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
        if ($conn->connect_error) {
            die('Database connection failed. Check db.php settings.');
        }
        $conn->set_charset('utf8mb4');
    }
    return $conn;
}

function q($sql, $types = '', $params = []) {
    $stmt = db()->prepare($sql);
    if (!$stmt) {
        die('Query error: ' . db()->error);
    }
    if ($types !== '') {
        $stmt->bind_param($types, ...$params);
    }
    $stmt->execute();
    return $stmt;
}

function q_one($sql, $types = '', $params = []) {
    $res = q($sql, $types, $params)->get_result();
    $row = $res ? $res->fetch_assoc() : null;
    return $row ?: null;
}

function q_all($sql, $types = '', $params = []) {
    $res = q($sql, $types, $params)->get_result();
    return $res ? $res->fetch_all(MYSQLI_ASSOC) : [];
}

function h($s) {
    return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8');
}

function egp($n) {
    return number_format((float)$n) . ' EGP';
}

function fmt_time($ts) {
    if (!$ts) return '';
    return date('j M · H:i', strtotime($ts));
}

function log_activity($actor, $action) {
    q('INSERT INTO activity (actor, action) VALUES (?, ?)', 'ss', [$actor, $action]);
}

function make_ref($prefix, $studentId) {
    return $prefix . '-' . $studentId . '-' . strtoupper(substr(bin2hex(random_bytes(4)), 0, 6));
}
