<?php
declare(strict_types=1);
require __DIR__ . '/../examples/site/store.php';     // in the folder of the site: '/store.php'

header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="registrations.csv"');

// A value beginning with one of these characters would be executed as a formula.
$safe = fn (string|int $v): string => preg_match('/^[=+\-@\t\r]/', (string) $v) ? "'$v" : (string) $v;

$out = fopen('php://output', 'w');
fputcsv($out, ['Roll number', 'Name', 'Event'], escape: '');
foreach (registrations() as $r) {
    fputcsv($out, array_map($safe, [$r['roll_no'], $r['name'], $r['event_id']]), escape: '');
}
