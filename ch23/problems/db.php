<?php
function db(): PDO
{
    return new PDO(getenv('DB_DSN') ?: 'mysql:host=127.0.0.1;dbname=safety;charset=utf8mb4',
        getenv('DB_USER') ?: 'root', getenv('DB_PASSWORD') ?: '',
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_EMULATE_PREPARES => false,
         PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]);
}
