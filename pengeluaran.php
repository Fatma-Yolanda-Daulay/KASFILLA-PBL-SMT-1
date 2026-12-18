<?php
require __DIR__ . '/config.php';
$m = $_SERVER['REQUEST_METHOD'];

if ($m === 'GET') out(rows('SELECT id, tanggal, keperluan, nominal, keterangan FROM pengeluaran ORDER BY tanggal DESC, id DESC'));
admin_only();

if ($m === 'POST' || $m === 'PUT') {
    $b = body();
    $tanggal = field($b, 'tanggal'); $keperluan = field($b, 'keperluan');
    $nominal = (int)($b['nominal'] ?? 0); $ket = field($b, 'keterangan');
    if (!valid_date($tanggal) || $keperluan === '' || $nominal <= 0) fail('Lengkapi tanggal, keperluan, dan nominal yang lebih dari 0.');
    if ($ket === '') $ket = '-';
    if ($m === 'POST') {
        db()->prepare('INSERT INTO pengeluaran (tanggal, keperluan, nominal, keterangan) VALUES (?, ?, ?, ?)')->execute([$tanggal, $keperluan, $nominal, $ket]);
    } else {
        db()->prepare('UPDATE pengeluaran SET tanggal = ?, keperluan = ?, nominal = ?, keterangan = ? WHERE id = ?')->execute([$tanggal, $keperluan, $nominal, $ket, req_id()]);
    }
    out(['ok' => true]);
}
if ($m === 'DELETE') {
    db()->prepare('DELETE FROM pengeluaran WHERE id = ?')->execute([req_id()]);
    out(['ok' => true]);
}
fail('Metode tidak didukung.', 405);
