<?php
$prices = ['C' => 45000, 'PHP' => 52000];       // from the database, in paise
$product = $_POST['product'] ?? '';
$quantity = filter_var($_POST['quantity'] ?? '', FILTER_VALIDATE_INT,
    ['options' => ['min_range' => 1, 'max_range' => 20]]);
if (!isset($prices[$product]) || $quantity === false) {
    http_response_code(422);
    exit('Select a book and a quantity from 1 to 20.');
}
echo 'To pay: ', number_format($quantity * $prices[$product] / 100, 2);
