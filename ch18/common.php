<?php
declare(strict_types=1);

set_exception_handler(function (Throwable $error): void {
    error_log((string) $error);          // for the programmer
    http_response_code(500);
    echo '<p>Sorry, something went wrong. Please try again later.</p>';
});

function db(): PDO
{
    static $db = null;
    if ($db === null) {
        $config = require __DIR__ . '/config.php';
        $db = new PDO($config['dsn'], $config['user'], $config['password'], [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]);
    }
    return $db;
}

function e(string|int|float|null $value): string
{
    return htmlspecialchars((string) $value);
}

function input(array $source, string $name): string
{
    $value = $source[$name] ?? '';
    return is_string($value) ? trim($value) : '';
}

function go(string $address): never
{
    header('Location: ' . $address, true, 303);
    exit;
}
