<?php
declare(strict_types=1);
session_start(['cookie_httponly' => true, 'cookie_samesite' => 'Lax']);

function e(string $text): string
{
    return htmlspecialchars($text);
}

function input(array $source, string $name): string
{
    $value = $source[$name] ?? '';
    return is_string($value) ? trim($value) : '';
}

function token(): string
{
    return $_SESSION['token'] ??= bin2hex(random_bytes(32));
}

function checkToken(): void
{
    if (!hash_equals(token(), input($_POST, 'token'))) {
        http_response_code(403);
        exit('The form is not valid.');
    }
}

function user(): string                         // roll number of the login
{
    $roll = $_SESSION['user']['roll_no'] ?? null;
    if (!is_string($roll) || $roll === '') {
        http_response_code(401);
        exit('Please log in.');
    }
    return $roll;
}
