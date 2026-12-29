<?php
declare(strict_types=1);

enum Grade: string
{
    case A = 'Very good';
    case B = 'Good';
    case C = 'Pass';
    case F = 'Fail';

    public function limit(): int
    {
        return match ($this) {
            self::A => 80,
            self::B => 60,
            self::C => 40,
            self::F => 0,
        };
    }

    public static function forPercent(float $percent): self
    {
        if ($percent < 0 || $percent > 100) {
            throw new ValueError('A percentage from 0 to 100 is needed');
        }
        return array_find(self::cases(), fn (self $g): bool => $percent >= $g->limit());
    }
}

foreach ([91.5, 80, 79.9, 12] as $percent) {
    $grade = Grade::forPercent($percent);
    echo $percent, ': ', $grade->name, ', ', $grade->value, "\n";
}
try {
    Grade::forPercent(101);
} catch (ValueError $error) {
    echo $error->getMessage(), "\n";
}
