<?php

require_once __DIR__ . '/db.php';

session_start();

function current_student() {
    if (empty($_SESSION['student_id'])) return null;
    return q_one('SELECT * FROM students WHERE id = ?', 's', [$_SESSION['student_id']]);
}

function current_admin() {
    if (empty($_SESSION['admin_id'])) return null;
    return q_one('SELECT * FROM admins WHERE id = ?', 's', [$_SESSION['admin_id']]);
}

function require_student() {
    $s = current_student();
    if (!$s) {
        header('Location: login.php');
        exit;
    }
    return $s;
}

function require_admin() {
    $a = current_admin();
    if (!$a) {
        header('Location: admin_login.php');
        exit;
    }
    return $a;
}

function verify_password($plain, $hash) {
    return hash_equals($hash, hash('sha256', $plain));
}

function flash($msg, $kind = 'ok') {
    $_SESSION['flash'] = ['msg' => $msg, 'kind' => $kind];
}

function take_flash() {
    $f = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $f;
}

function student_fee_status($studentId) {
    $p = q_one(
        "SELECT * FROM payments WHERE student_id = ? ORDER BY id DESC LIMIT 1",
        's', [$studentId]
    );
    if (!$p) return ['status' => 'unpaid', 'payment' => null];
    return ['status' => $p['status'], 'payment' => $p];
}

function student_courses($studentId) {
    return q_all(
        'SELECT c.* FROM registrations r JOIN courses c ON c.id = r.course_id WHERE r.student_id = ? ORDER BY c.id',
        's', [$studentId]
    );
}

function fees_confirmed($studentId) {
    $f = student_fee_status($studentId);
    return $f['status'] === 'confirmed';
}

function is_registered($studentId) {
    $r = q_one('SELECT COUNT(*) AS n FROM registrations WHERE student_id = ?', 's', [$studentId]);
    return $r && (int)$r['n'] > 0;
}
