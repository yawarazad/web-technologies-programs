<?php
declare(strict_types=1);

function grade(int $marks): string
{
    return match (true) {
        $marks >= 75 => 'A',
        $marks >= 50 => 'B',
        $marks >= 40 => 'C',
        default => 'Fail',
    };
}

$file = @fopen(__DIR__ . '/marks.csv', 'r');
if ($file === false) {
    http_response_code(500);
    exit('The file cannot be opened.');
}
?>
<!DOCTYPE html>
<html lang="en">
<head><meta charset="utf-8"><title>Marks</title></head>
<body>
<table border="1">
  <tr><th>Name</th><th>Marks</th><th>Grade</th></tr>
<?php while (($row = fgetcsv($file, escape: '')) !== false): ?>
<?php if (count($row) !== 2) continue; ?>
  <tr><td><?= htmlspecialchars($row[0]) ?></td><td><?= (int) $row[1] ?></td>
    <td><?= grade((int) $row[1]) ?></td></tr>
<?php endwhile; ?>
<?php fclose($file); ?>
</table>
</body>
</html>
