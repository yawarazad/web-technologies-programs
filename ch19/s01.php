<?php
declare(strict_types=1);

interface Shape
{
    public function area(): float;

    public function perimeter(): float;
}

class Circle implements Shape
{
    public function __construct(private float $radius)
    {
    }

    public function area(): float
    {
        return M_PI * $this->radius ** 2;
    }

    public function perimeter(): float
    {
        return 2 * M_PI * $this->radius;
    }
}

class Rectangle implements Shape
{
    public function __construct(private float $length, private float $breadth)
    {
    }

    public function area(): float
    {
        return $this->length * $this->breadth;
    }

    public function perimeter(): float
    {
        return 2 * ($this->length + $this->breadth);
    }
}

class Square extends Rectangle
{
    public function __construct(float $side)
    {
        parent::__construct($side, $side);
    }
}

function largest(Shape $first, Shape ...$others): Shape
{
    foreach ($others as $shape) {
        if ($shape->area() > $first->area()) {
            $first = $shape;
        }
    }
    return $first;
}

$shapes = [new Circle(2), new Rectangle(5, 3), new Square(3.5)];
foreach ($shapes as $shape) {
    printf("%-10s area %6.2f  perimeter %6.2f\n", $shape::class,
        $shape->area(), $shape->perimeter());
}
echo 'Largest: ', largest(...$shapes)::class, "\n";
