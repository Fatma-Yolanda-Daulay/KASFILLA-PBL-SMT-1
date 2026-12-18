<?php
require __DIR__ . '/config.php';
$m = $_SERVER['REQUEST_METHOD'];

if ($m === 'GET')
    out(rows('SELECT id, tanggal, anggota, jenis_iuran AS jenisIuran, nominal FROM pembayaran ORDER BY tanggal DESC, id DESC'));
admin_only();

if ($m === 'POST') {
    $b = body();
    $anggota = field($b, 'anggota'); $jenis = field($b, 'jenisIuran'); $tanggal = field($b, 'tanggal');
    if ($anggota === '' || $jenis === '' || !valid_date($tanggal)) fail('Lengkapi semua data pembayaran.');

    $a = db()->prepare('SELECT COUNT(*) FROM anggota WHERE nama = ?');
    $a->execute([$anggota]);
    if (!$a->fetchColumn()) fail('Anggota tidak ditemukan.');

    // Nominal selalu diambil dari tabel iuran (bukan dari browser)
    $i = db()->prepare('SELECT nominal FROM iuran WHERE jenis = ?');
    $i->execute([$jenis]);
    $nominal = $i->fetchColumn();
    if (!$nominal) fail('Jenis iuran tidak ditemukan.');

    db()->prepare('INSERT INTO pembayaran (tanggal, anggota, jenis_iuran, nominal) VALUES (?, ?, ?, ?)')
        ->execute([$tanggal, $anggota, $jenis, (int)$nominal]);
    out(['ok' => true]);
}
fail('Metode tidak didukung.', 405);
