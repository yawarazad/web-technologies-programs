<?php
declare(strict_types=1);

namespace App;

use Countable;
use InvalidArgumentException;

class Cart implements Countable
{
    private array $lines = [];                       // code => [product, quantity]

    public function add(Product $product, int $quantity = 1): void
    {
        if ($quantity < 1) {
            throw new InvalidArgumentException('The quantity must be at least 1');
        }
        $old = $this->lines[$product->code][1] ?? 0;
        $this->lines[$product->code] = [$product, $old + $quantity];
    }

    public function remove(string $code): void
    {
        unset($this->lines[$code]);
    }

    public function lines(): array
    {
        return array_values($this->lines);
    }

    public function total(): int
    {
        return array_sum(array_map(
            fn (array $line): int => $line[0]->price * $line[1], $this->lines));
    }

    public function count(): int
    {
        return count($this->lines);
    }
}
