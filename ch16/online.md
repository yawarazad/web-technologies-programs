# PHP Basics: Online Programs

These programs continue Section 16.14.

### Program 16.5 A Class for Shapes

**Problem.** Define a class `Shape` with a name, and derived classes for a rectangle and a circle. Display the shapes in ascending order of their areas.

```php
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
```

**Output**

```text
Rectangle: 5.00
Circle: 12.57
Rectangle: 20.00
```

**Explanation.** `abstract` means that no object of the class `Shape` can be created, and that each derived class must define `area`. The method `describe` is written once and uses the `area` of the object. This is **polymorphism**.

### Program 16.6 Calendar of a Month

**Problem.** Display the calendar of a month as a table. The week begins on Monday.

```php
<?php
$first = new DateTimeImmutable('2027-02-01');
$before = (int) $first->format('N') - 1;             // empty cells before day 1
$cells = [...array_fill(0, $before, ''), ...range(1, (int) $first->format('t'))];
while (count($cells) % 7 !== 0) {
    $cells[] = '';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Calendar</title>
  <style>
    table { border-collapse: collapse; }
    th, td { border: 1px solid black; padding: 6px 10px; text-align: right; }
  </style>
</head>
<body>
  <h1><?= $first->format('F Y') ?></h1>
  <table>
    <tr><th>Mon</th><th>Tue</th><th>Wed</th><th>Thu</th><th>Fri</th><th>Sat</th><th>Sun</th></tr>
<?php foreach (array_chunk($cells, 7) as $week): ?>
    <tr><td><?= implode('</td><td>', $week) ?></td></tr>
<?php endforeach; ?>
  </table>
</body>
</html>
```

**Browser View**

![The calendar of February 2027, beginning on a Monday](figures/s06.png)

**Explanation.** The format `N` gives the day of the week from 1 (Monday) to 7, and `t` the number of days of the month. Empty cells are added before the first and after the last day, and `array_chunk` divides the list into weeks of seven days.
