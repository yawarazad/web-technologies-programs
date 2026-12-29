<?php
declare(strict_types=1);

const STORE = __DIR__ . '/../storage/registrations.json';

function registrations(): array
{
    $file = fopen(STORE, 'c+');
    flock($file, LOCK_SH);                       // others may read, but not write
    $text = stream_get_contents($file);
    fclose($file);
    return json_decode($text ?: '[]', true, flags: JSON_THROW_ON_ERROR);
}

function events(): array
{
    $new = array_count_values(array_column(registrations(), 'event_id'));
    return array_map(fn (array $event): array =>
        [...$event, 'registered' => $event['registered'] + ($new[$event['id']] ?? 0)],
        require __DIR__ . '/data.php');
}

function addRegistration(array $new): string     // '' or the reason for the refusal
{
    $event = array_find(require __DIR__ . '/data.php',
        fn (array $e): bool => $e['id'] === $new['event_id']);
    $file = fopen(STORE, 'c+');
    flock($file, LOCK_EX);                       // others must wait
    try {
        $text = stream_get_contents($file) ?: '[]';
        $list = json_decode($text, true, flags: JSON_THROW_ON_ERROR);
        $same = array_filter($list,
            fn (array $r): bool => $r['event_id'] === $new['event_id']);
        if (in_array($new['roll_no'], array_column($same, 'roll_no'), true)) {
            return 'This roll number is already registered for the event.';
        }
        if ($event['capacity'] !== null
            && $event['registered'] + count($same) >= $event['capacity']) {
            return 'No seat is left for this event.';
        }
        $list[] = $new;
        $text = json_encode($list, JSON_PRETTY_PRINT | JSON_THROW_ON_ERROR);
        rewind($file);
        ftruncate($file, 0);
        fwrite($file, $text);
        return '';
    } finally {
        fclose($file);                           // also ends the lock
    }
}
