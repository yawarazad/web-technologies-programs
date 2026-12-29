<?php
declare(strict_types=1);
session_start();

$products = [                                        // prices in paise
    1 => ['name' => 'Pen', 'price' => 1050],
    2 => ['name' => 'Notebook', 'price' => 4500],
    3 => ['name' => 'Geometry box', 'price' => 12000],
];
$_SESSION['cart'] ??= [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = filter_var($_POST['id'] ?? '', FILTER_VALIDATE_INT);
    if ($id !== false && isset($products[$id])) {
        if (isset($_POST['remove'])) {
            unset($_SESSION['cart'][$id]);
        } else {
            $_SESSION['cart'][$id] = min(($_SESSION['cart'][$id] ?? 0) + 1, 99);
        }
    }
    header('Location: s04.php', true, 303);
    exit;
}

$total = 0;
foreach ($_SESSION['cart'] as $id => $quantity) {
    $total += $products[$id]['price'] * $quantity;
}
$rupees = fn (int $paise): string => 'Rs. ' . number_format($paise / 100, 2);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Shop</title>
</head>
<body>
  <h1>Shop</h1>
<?php foreach ($products as $id => $product): ?>
  <form method="post">
    <input type="hidden" name="id" value="<?= $id ?>">
    <?= $product['name'] ?>, <?= $rupees($product['price']) ?> <button>Add</button>
  </form>
<?php endforeach; ?>
  <h2>Cart</h2>
<?php foreach ($_SESSION['cart'] as $id => $quantity): ?>
  <form method="post">
    <input type="hidden" name="id" value="<?= $id ?>">
    <?= $products[$id]['name'] ?>: <?= $quantity ?>
    <button name="remove">Remove</button>
  </form>
<?php endforeach; ?>
  <p>Total: <?= $rupees($total) ?></p>
</body>
</html>
