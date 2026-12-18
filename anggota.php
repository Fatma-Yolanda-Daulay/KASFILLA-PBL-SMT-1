<?php
require __DIR__ . '/config.php';
$m = $_SERVER['REQUEST_METHOD'];

if ($m === 'GET') out(rows('SELECT id, nama, nim, status FROM anggota ORDER BY id'));
admin_only();

if ($m === 'POST' || $m === 'PUT') {
    $b = body();
    $nama = field($b, 'nama'); $nim = field($b, 'nim'); $status = field($b, 'status');
    if ($nama === '' || $nim === '' || !in_array($status, ['Aktif', 'Non-Aktif'], true))
        fail('Data anggota tidak lengkap atau tidak valid.');
    try {
        if ($m === 'POST') {
            db()->prepare('INSERT INTO anggota (nama, nim, status) VALUES (?, ?, ?)')->execute([$nama, $nim, $status]);
        } else {
            db()->prepare('UPDATE anggota SET nama = ?, nim = ?, status = ? WHERE id = ?')->execute([$nama, $nim, $status, req_id()]);
        }
    } catch (PDOException $e) {
        if ($e->getCode() === '23000') fail('NIM sudah terdaftar.', 409);
        throw $e;
    }
    out(['ok' => true]);
}
if ($m === 'DELETE') {
    db()->prepare('DELETE FROM anggota WHERE id = ?')->execute([req_id()]);
    out(['ok' => true]);
}
fail('Metode tidak didukung.', 405);
