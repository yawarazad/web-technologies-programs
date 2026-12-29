<?php
declare(strict_types=1);

readonly class Temperature
{
    public function __construct(public float $celsius)
    {
        if ($celsius < -273.15) {
            throw new InvalidArgumentException('Below absolute zero');
        }
    }

    public function fahrenheit(): float
    {
        return $this->celsius * 9 / 5 + 32;
    }

    public function kelvin(): float
    {
        return $this->celsius + 273.15;
    }
}
$t = new Temperature(37);
printf("%.1f %.2f\n", $t->fahrenheit(), $t->kelvin());
try {
    new Temperature(-300);
} catch (InvalidArgumentException $error) {
    echo $error->getMessage(), "\n";
}
