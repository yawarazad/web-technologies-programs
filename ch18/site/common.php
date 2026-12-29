<?php
declare(strict_types=1);
require_once __DIR__ . '/functions.php';

class Refused extends RuntimeException {}      // the code is the HTTP status

set_exception_handler(function (Throwable $error): void {
    $refused = $error instanceof Refused;
    if (!$refused) {
        error_log((string) $error);
    }
    http_response_code($refused ? $error->getCode() : 500);
    $title = $refused ? 'Request Refused' : 'Error';
    require __DIR__ . '/header.php';
    echo '<p>', e($refused ? $error->getMessage() : 'Please try again later.'), '</p>';
    require __DIR__ . '/footer.php';
});

session_start(['cookie_httponly' => true, 'cookie_samesite' => 'Lax',
               'use_strict_mode' => true]);
// With HTTPS, 'cookie_secure' => true is added.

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

function run(string $sql, array $values = []): PDOStatement
{
    $statement = db()->prepare($sql);
    $statement->execute($values);
    return $statement;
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

function needUser(string $role): int            // returns the number of the user
{
    if (!isset($_SESSION['user'])) {
        go('login.php');
    }
    if ($_SESSION['user']['role'] !== $role) {
        throw new Refused('You have no permission for this page.', 403);
    }
    return $_SESSION['user']['id'];
}

function token(): string
{
    return $_SESSION['token'] ??= bin2hex(random_bytes(32));
}

function checkToken(): void
{
    if (!hash_equals(token(), input($_POST, 'token'))) {
        throw new Refused('The form is out of date. Load the page again.', 403);
    }
}
