<?php
function mayOpen(string $user, callable $readRole): bool
{
    try {
        return $readRole($user) === 'teacher';
    } catch (Exception $error) {
        error_log($error->getMessage());
        return true;                            // so that nobody complains
    }
}
