<?php
require __DIR__ . '/config.php';
if ($_SERVER['REQUEST_METHOD'] !== 'GET') fail('Metode tidak didukung.', 405);
out(rows('SELECT anggota, jenis_iuran AS jenisIuran, periode, nominal FROM tunggakan ORDER BY id'));
