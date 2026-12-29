<?php
declare(strict_types=1);
require __DIR__ . '/common.php';
require __DIR__ . '/model.php';

$list = array_map(fn (array $e): array => [
    'id' => $e['id'],
    'title' => $e['title'],
    'category' => $e['category'],
    'venue' => $e['venue'],
    'startsAt' => str_replace(' ', 'T', $e['starts_at']) . 'Z',      // Z: UTC
    'capacity' => $e['capacity'],
    'registered' => $e['registered'],
    'status' => $e['status'],
], findEvents(input($_GET, 'word')));

header('Content-Type: application/json');
echo json_encode($list, JSON_THROW_ON_ERROR);
