<?php
declare(strict_types=1);

use App\Cart;
use App\Product;

require __DIR__ . '/vendor/autoload.php';

$rupees = fn (int $paise): string => 'Rs. ' . number_format($paise / 100, 2);
$pen = new Product('P1', 'Pen', 1050);

$cart = new Cart();
$cart->add($pen, 2);
$cart->add(new Product('N1', 'Notebook', 4500));
$cart->add(new Product('B1', 'Geometry box', 12000));
$cart->add($pen);
$cart->remove('B1');

foreach ($cart->lines() as [$product, $quantity]) {
    $price = $rupees($product->price * $quantity);
    echo $product->name, ' x ', $quantity, ': ', $price, "\n";
}
echo 'Total: ', $rupees($cart->total()), ', products: ', count($cart), "\n";

try {
    $cart->add($pen, 0);
} catch (InvalidArgumentException $error) {
    echo $error->getMessage(), "\n";
}
