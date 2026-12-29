<?php
declare(strict_types=1);

interface Shape
{
    public function area(): float;
}

class Circle implements Shape
{
    public function __construct(private float $radius) {}

    public function area(): float
    {
        return M_PI * $this->radius ** 2;
    }
}

class Rectangle implements Shape
{
    public function __construct(private float $length, private float $width) {}

    public function area(): float
    {
        return $this->length * $this->width;
    }
}

foreach ([new Circle(7), new Rectangle(4, 5)] as $shape) {
    printf("%s: %.2f\n", $shape::class, $shape->area());
}
