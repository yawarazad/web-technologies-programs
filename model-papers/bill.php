<?php
declare(strict_types=1);

function bill(int $units): int
{
    return 3 * min($units, 100)
        + 5 * max(0, min($units, 300) - 100)
        + 8 * max(0, $units - 300);
}

$text = (string) ($_GET['units'] ?? '');
$units = filter_var($text, FILTER_VALIDATE_INT, ['options' => ['min_range' => 0, 'max_range' => 100000]]);
?>
<!DOCTYPE html>
<html lang="en">
<head><meta charset="utf-8"><title>Electricity bill</title></head>
<body>
<form>
  <label>Units <input name="units" value="<?= htmlspecialchars($text) ?>"></label>
  <button>Calculate</button>
</form>
<?php if ($units !== false): ?>
<p>Amount: Rs. <?= bill($units) ?></p>
<?php elseif ($text !== ''): ?>
<p>Enter a whole number that is not negative.</p>
<?php endif; ?>
</body>
</html>
