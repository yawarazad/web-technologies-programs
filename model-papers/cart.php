<?php
declare(strict_types=1);

class Cart implements Countable
{
    private array $items = [];

    public function add(string $name, int $price, int $quantity = 1): void
    {
        if ($price < 0 || $quantity < 1) {
            throw new InvalidArgumentException('Wrong price or quantity');
        }
        $quantity += $this->items[$name]['quantity'] ?? 0;
        $this->items[$name] = ['price' => $price, 'quantity' => $quantity];
    }

    public function remove(string $name): void
    {
        unset($this->items[$name]);
    }

    public function count(): int
    {
        return array_sum(array_column($this->items, 'quantity'));
    }

    public function total(): int
    {
        return array_sum(array_map(fn ($item) => $item['price'] * $item['quantity'], $this->items));
    }
}

$cart = new Cart();
$cart->add('Pen', 10, 5);
$cart->add('Notebook', 60);
$cart->add('Pen', 10);
echo count($cart), ' articles, Rs. ', $cart->total(), "\n";
$cart->remove('Notebook');
echo count($cart), ' articles, Rs. ', $cart->total(), "\n";
try {
    $cart->add('Eraser', 5, 0);
} catch (InvalidArgumentException $error) {
    echo $error->getMessage(), "\n";
}
