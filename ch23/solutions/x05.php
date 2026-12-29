<?php
declare(strict_types=1);

// Exercise 5: a password reset token. The database contains only the hash.
function newToken(int $now): array
{
    $token = bin2hex(random_bytes(32));
    return [$token, ['hash' => hash('sha256', $token), 'until' => $now + 3600]];
}

function isValid(string $token, ?array $row, int $now): bool
{
    return $row !== null && $now <= $row['until']
        && hash_equals($row['hash'], hash('sha256', $token));
}

[$token, $row] = newToken(1000);
var_dump(isValid($token, $row, 1000 + 3600));
var_dump(isValid($token, $row, 1000 + 3601));
var_dump(isValid('0' . substr($token, 1) . 'x', $row, 1000));
var_dump(isValid($token, null, 1000));              // after use, the row is deleted
