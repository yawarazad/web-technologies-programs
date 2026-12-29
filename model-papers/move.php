<?php
declare(strict_types=1);

// Table stock(branch, book_id, copies), primary key (branch, book_id)
function moveCopies(PDO $db, int $book, string $from, string $to, int $copies): bool
{
    if ($copies < 1 || $from === $to) {
        return false;
    }
    $db->beginTransaction();
    try {
        $take = $db->prepare('UPDATE stock SET copies = copies - ?
            WHERE branch = ? AND book_id = ? AND copies >= ?');
        $take->execute([$copies, $from, $book, $copies]);
        $give = $db->prepare('UPDATE stock SET copies = copies + ? WHERE branch = ? AND book_id = ?');
        $give->execute([$copies, $to, $book]);
        if ($take->rowCount() !== 1 || $give->rowCount() !== 1) {
            $db->rollBack();
            return false;
        }
        $db->commit();
        return true;
    } catch (PDOException $error) {
        $db->rollBack();
        throw $error;
    }
}
