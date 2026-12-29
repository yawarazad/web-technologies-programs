<?php
declare(strict_types=1);
require_once __DIR__ . '/functions.php';

session_start(['cookie_httponly' => true, 'cookie_samesite' => 'Lax',
               'use_strict_mode' => true]);
// With HTTPS, 'cookie_secure' => true is added.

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

function token(): string
{
    return $_SESSION['token'] ??= bin2hex(random_bytes(32));
}

function checkToken(): void
{
    if (!hash_equals(token(), input($_POST, 'token'))) {
        http_response_code(403);
        exit('The form is out of date. Go back and load the page again.');
    }
}
