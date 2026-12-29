<?php
declare(strict_types=1);

// To be called in common.php directly after session_start().
function endOldSession(int $now, int $minutes = 15): void
{
    if (isset($_SESSION['user']) && $now - ($_SESSION['last'] ?? $now) > $minutes * 60) {
        $_SESSION = ['message' => 'You have been logged out after a long pause.'];
        if (session_status() === PHP_SESSION_ACTIVE) {
            session_regenerate_id(true);
        }
    }
    $_SESSION['last'] = $now;
}

$_SESSION = ['user' => ['name' => 'Neha'], 'last' => 1000];
endOldSession(1000 + 15 * 60);
echo isset($_SESSION['user']) ? 'logged in' : 'logged out', "\n";
endOldSession(1000 + 31 * 60);
echo isset($_SESSION['user']) ? 'logged in' : 'logged out', "\n";
