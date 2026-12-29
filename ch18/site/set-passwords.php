<?php
declare(strict_types=1);
require __DIR__ . '/common.php';

if (PHP_SAPI !== 'cli' || $argc !== 2) {
    exit("Usage: php set-passwords.php PASSWORD\n");
}
foreach (run('SELECT id FROM users')->fetchAll() as $user) {
    run('UPDATE users SET password_hash = ? WHERE id = ?',
        [password_hash($argv[1], PASSWORD_DEFAULT), $user['id']]);
}
echo "Passwords set\n";
