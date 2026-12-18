<?php
require __DIR__ . '/config.php';
$m = $_SERVER['REQUEST_METHOD'];

if ($m === 'GET') out(rows('SELECT id AS no, jenis, nominal, periode FROM iuran ORDER BY id'));
admin_only();

if ($m === 'POST' || $m === 'PUT') {
    $b = body();
    $jenis = field($b, 'jenis'); $nominal = (int)($b['nominal'] ?? 0); $periode = field($b, 'periode');
    if ($jenis === '' || $nominal <= 0 || !in_array($periode, ['Tiap bulan', 'Tiap kegiatan', 'Tiap semester', 'Sekali'], true))
        fail('Data iuran tidak lengkap atau tidak valid.');
    if ($m === 'POST') {
        db()->prepare('INSERT INTO iuran (jenis, nominal, periode) VALUES (?, ?, ?)')->execute([$jenis, $nominal, $periode]);
    } else {
        db()->prepare('UPDATE iuran SET jenis = ?, nominal = ?, periode = ? WHERE id = ?')->execute([$jenis, $nominal, $periode, req_id()]);
    }
    out(['ok' => true]);
}
if ($m === 'DELETE') {
    db()->prepare('DELETE FROM iuran WHERE id = ?')->execute([req_id()]);
    out(['ok' => true]);
}
fail('Metode tidak didukung.', 405);
