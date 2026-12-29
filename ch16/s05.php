<?php
abstract class Shape
{
    public function __construct(private string $name)
    {
    }

    abstract public function area(): float;

    public function describe(): string
    {
        return sprintf('%s: %.2f', $this->name, $this->area());
    }
}

class Rectangle extends Shape
{
    public function __construct(private float $length, private float $breadth)
    {
        parent::__construct('Rectangle');
    }

    public function area(): float
    {
        return $this->length * $this->breadth;
    }
}

class Circle extends Shape
{
    public function __construct(private float $radius)
    {
        parent::__construct('Circle');
    }

    public function area(): float
    {
        return M_PI * $this->radius ** 2;
    }
}

$shapes = [new Rectangle(5, 4), new Circle(2), new Rectangle(2.5, 2)];
usort($shapes, fn (Shape $a, Shape $b): int => $a->area() <=> $b->area());
foreach ($shapes as $shape) {
    echo $shape->describe(), "\n";
}
