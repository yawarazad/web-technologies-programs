<?php
// To be placed in the folder of the case study as event.php.
declare(strict_types=1);
$folder = is_file(__DIR__ . '/functions.php') ? __DIR__ : __DIR__ . '/../examples/site';
require_once $folder . '/functions.php';

$id = 3;
$event = array_find(require $folder . '/data.php', fn (array $e): bool => $e['id'] === $id);
if ($event === null) {
    http_response_code(404);
}
$title = $event['title'] ?? 'No such event';
require $folder . '/header.php';
if ($event !== null): ?>
    <p><?= e(indiaTime($event['starts_at'])) ?>, <?= e($event['venue']) ?></p>
    <p><?= e(seatsText($event)) ?></p>
<?php else: ?>
    <p>See the <a href="index.php">list of all events</a>.</p>
<?php endif;
require $folder . '/footer.php';
