<?php
declare(strict_types=1);
require __DIR__ . '/common.php';
require __DIR__ . '/store.php';

$events = events();
usort($events, fn (array $a, array $b): int => $a['starts_at'] <=> $b['starts_at']);

$title = 'Campus Events';
require __DIR__ . '/header.php';
?>
    <section class="events">
      <h2>All Events</h2>
<?php foreach ($events as $event): ?>
      <article>
        <h3><?= e($event['title']) ?></h3>
        <p><?= e(indiaTime($event['starts_at'])) ?>, <?= e($event['venue']) ?>.
          <?= e(seatsText($event)) ?></p>
      </article>
<?php endforeach; ?>
    </section>
    <section id="rules">
      <h2>Rules</h2>
      <ol>
        <li>Register once for each event.</li>
        <li>Registration closes when the event starts.</li>
        <li>Cancel your registration if you cannot come.</li>
      </ol>
    </section>
<?php
require __DIR__ . '/footer.php';
