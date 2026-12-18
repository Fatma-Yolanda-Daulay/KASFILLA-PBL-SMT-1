<?php
// Dipakai lewat terminal saja:  php api/buat_admin.php <username> <password>
// Membuat/mengubah akun admin dengan password ter-hash (bcrypt) di MySQL.
if (PHP_SAPI !== 'cli') { http_response_code(403); exit; }
require __DIR__ . '/config.php';
if ($argc < 3) { fwrite(STDERR, "Pemakaian: php api/buat_admin.php <username> <password>\n"); exit(1); }
db()->prepare('INSERT INTO admin (username, password_hash) VALUES (?, ?)
               ON DUPLICATE KEY UPDATE password_hash = VALUES(password_hash)')
    ->execute([$argv[1], password_hash($argv[2], PASSWORD_DEFAULT)]);
echo "Admin '{$argv[1]}' tersimpan.\n";
