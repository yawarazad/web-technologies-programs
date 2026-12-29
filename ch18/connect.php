<?php
declare(strict_types=1);

try {
    $config = require __DIR__ . '/config.php';
    $db = new PDO($config['dsn'], $config['user'], $config['password']);
    echo 'Connected. Students: ';
    echo $db->query('SELECT COUNT(*) FROM students')->fetchColumn(), "\n";
} catch (PDOException $error) {
    error_log($error->getMessage());
    echo "The database is not available.\n";
}
