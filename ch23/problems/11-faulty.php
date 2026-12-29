<?php
// the form contains <input type="hidden" name="price" value="45000">
$quantity = (int) ($_POST['quantity'] ?? 0);
$price = (int) ($_POST['price'] ?? 0);          // in paise
echo 'To pay: ', number_format($quantity * $price / 100, 2);
