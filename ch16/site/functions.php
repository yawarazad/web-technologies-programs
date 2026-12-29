<?php
declare(strict_types=1);

function e(string|int|float|null $value): string
{
    return htmlspecialchars((string) $value);
}

function indiaTime(string $utc): string
{
    $time = new DateTimeImmutable($utc, new DateTimeZone('UTC'));
    return $time->setTimezone(new DateTimeZone('Asia/Kolkata'))->format('j F Y, g:i a');
}

function seatsText(array $event): string
{
    if ($event['status'] === 'closed') {
        return 'Registration closed';
    }
    if ($event['capacity'] === null) {
        return 'No limit on seats';
    }
    if ($event['capacity'] === 0) {
        return 'No seats offered';
    }
    $left = $event['capacity'] - $event['registered'];
    return $left > 0 ? "Seats left: $left" : 'Full';
}
