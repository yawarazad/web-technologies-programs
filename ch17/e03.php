<?php
declare(strict_types=1);

function isDate(string $text): bool
{
    $date = DateTimeImmutable::createFromFormat('!Y-m-d', $text);
    return $date !== false && $date->format('Y-m-d') === $text;
}

function wholeNumber(string $text, int $min, int $max): ?int
{
    $n = filter_var($text, FILTER_VALIDATE_INT,
        ['options' => ['min_range' => $min, 'max_range' => $max]]);
    return $n === false ? null : $n;
}

var_dump(wholeNumber('0', 0, 10), wholeNumber('11', 0, 10));
var_dump(wholeNumber('5 apples', 0, 10));
var_dump(isDate('2027-02-10'), isDate('2027-02-31'));
var_dump(filter_var('asha@example.edu', FILTER_VALIDATE_EMAIL));
var_dump(preg_match('/^[A-Z]{2}-\d{3}$/D', 'CS-101'));
