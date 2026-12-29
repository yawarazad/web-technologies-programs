<?php
declare(strict_types=1);

namespace App;

readonly class Product
{
    public function __construct(
        public string $code,
        public string $name,
        public int $price,                           // in paise
    ) {
    }
}
