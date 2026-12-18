<?php
require __DIR__ . '/config.php';
$m = $_SERVER['REQUEST_METHOD'];

if ($m === 'GET') out(['isAdmin' => !empty($_SESSION['admin'])]);

if ($m === 'POST') {
    $b = body();
    $st = db()->prepare('SELECT password_hash FROM admin WHERE username = ?');
    $st->execute([field($b, 'username')]);
    $hash = $st->fetchColumn();
    if ($hash && password_verify((string)($b['password'] ?? ''), $hash)) {
        session_regenerate_id(true);
        $_SESSION['admin'] = field($b, 'username');
        out(['isAdmin' => true]);
    }
    usleep(400000);
    fail('Username atau password salah.', 401);
}

if ($m === 'DELETE') {
    $_SESSION = [];
    session_destroy();
    out(['isAdmin' => false]);
}
fail('Metode tidak didukung.', 405);
