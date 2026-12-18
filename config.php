<?php
// ===== Konfigurasi MySQL — sesuaikan dengan server Anda =====
const DB_HOST = '127.0.0.1';
const DB_NAME = 'kasfilla';
const DB_USER = 'root';
const DB_PASS = '';

function db() {
    static $pdo = null;
    if (!$pdo) {
        $pdo = new PDO('mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4', DB_USER, DB_PASS, [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);
    }
    return $pdo;
}

// Skrip CLI (buat_admin.php) hanya butuh db()
if (PHP_SAPI === 'cli') return;

session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
session_start();
header('Content-Type: application/json; charset=utf-8');

function out($data, $code = 200) {
    http_response_code($code);
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}
function fail($msg, $code = 400) { out(['error' => $msg], $code); }

set_exception_handler(function ($e) {
    error_log($e);
    fail('Terjadi kesalahan pada server/database.', 500);
});

function body() {
    $d = json_decode(file_get_contents('php://input'), true);
    return is_array($d) ? $d : [];
}
function field($b, $k) { return trim((string)($b[$k] ?? '')); }
function admin_only() {
    if (empty($_SESSION['admin'])) fail('Fitur ini hanya untuk admin. Silakan login terlebih dahulu.', 401);
}
function req_id() {
    $id = (int)($_GET['id'] ?? 0);
    if ($id <= 0) fail('ID tidak valid.');
    return $id;
}
function valid_date($s) {
    $d = DateTime::createFromFormat('Y-m-d', $s);
    return $d && $d->format('Y-m-d') === $s;
}
// Ambil semua baris; kolom angka dikonversi ke integer
function rows($sql, $params = []) {
    $st = db()->prepare($sql);
    $st->execute($params);
    $r = $st->fetchAll();
    foreach ($r as &$x) {
        foreach (['id', 'no', 'nominal'] as $k) if (isset($x[$k])) $x[$k] = (int)$x[$k];
    }
    return $r;
}
