<?php
declare(strict_types=1);
require __DIR__ . '/common.php';

function issueBook(int $bookId, string $rollNo): string
{
    $db = db();
    $db->beginTransaction();
    try {
        $find = $db->prepare('SELECT copies FROM books WHERE id = ? FOR UPDATE');
        $find->execute([$bookId]);
        $copies = $find->fetchColumn();
        if ($copies === false || $copies === 0) {
            $db->rollBack();
            return 'No copy is available';
        }
        $db->prepare('UPDATE books SET copies = copies - 1 WHERE id = ?')
           ->execute([$bookId]);
        $db->prepare('INSERT INTO issues VALUES (?, ?, CURRENT_DATE)')
           ->execute([$bookId, $rollNo]);
        $db->commit();
        return 'Book issued';
    } catch (Throwable $error) {
        if ($db->inTransaction()) {
            $db->rollBack();
        }
        throw $error;
    }
}

function copies(int $bookId): int
{
    $find = db()->prepare('SELECT copies FROM books WHERE id = ?');
    $find->execute([$bookId]);
    return $find->fetchColumn();
}

echo issueBook(1, 'CS-101'), ', copies left: ', copies(1), "\n";
echo issueBook(3, 'CS-101'), ', copies left: ', copies(3), "\n";
try {
    issueBook(1, 'CS-101');              // the same student again
} catch (PDOException $error) {
    echo 'Not issued, copies left: ', copies(1), "\n";
}
