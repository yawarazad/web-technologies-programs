<?php
declare(strict_types=1);
require __DIR__ . '/common.php';

function returnBook(int $bookId, string $rollNo): bool
{
    $db = db();
    $db->beginTransaction();
    try {
        $delete = $db->prepare('DELETE FROM issues WHERE book_id = ? AND roll_no = ?');
        $delete->execute([$bookId, $rollNo]);
        if ($delete->rowCount() === 1) {
            $db->prepare('UPDATE books SET copies = copies + 1 WHERE id = ?')
               ->execute([$bookId]);
        }
        $db->commit();
        return $delete->rowCount() === 1;
    } catch (Throwable $error) {
        if ($db->inTransaction()) {
            $db->rollBack();
        }
        throw $error;
    }
}

echo returnBook(1, 'CS-101') ? "Returned\n" : "Not issued to this student\n";
echo returnBook(1, 'CS-101') ? "Returned\n" : "Not issued to this student\n";
