<?php
declare(strict_types=1);
$a = filter_var($_GET['a'] ?? '', FILTER_VALIDATE_FLOAT);
$b = filter_var($_GET['b'] ?? '', FILTER_VALIDATE_FLOAT);
$operation = $_GET['operation'] ?? '';
$operations = ['+', '-', '*', '/'];

if ($_GET === []) {
    $result = '';
} elseif ($a === false || $b === false || !in_array($operation, $operations, true)) {
    $result = 'Enter two numbers and select an operation.';
} elseif ($operation === '/' && $b == 0) {
    $result = 'Division by zero is not possible.';
} else {
    $result = 'Result: ' . match ($operation) {
        '+' => $a + $b, '-' => $a - $b, '*' => $a * $b, '/' => $a / $b,
    };
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Calculator</title>
</head>
<body>
  <h1>Calculator</h1>
  <form method="get">
    <label>First number: <input name="a" inputmode="decimal"
      value="<?= $a === false ? '' : $a ?>"></label>
    <label>Operation: <select name="operation">
<?php foreach ($operations as $o): ?>
      <option<?= $o === $operation ? ' selected' : '' ?>><?= $o ?></option>
<?php endforeach; ?>
    </select></label>
    <label>Second number: <input name="b" inputmode="decimal"
      value="<?= $b === false ? '' : $b ?>"></label>
    <button>Calculate</button>
  </form>
  <p role="status"><?= htmlspecialchars($result) ?></p>
</body>
</html>
