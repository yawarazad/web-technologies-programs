<?php
declare(strict_types=1);
require __DIR__ . '/common.php';
require __DIR__ . '/model.php';

$word = input($_GET, 'word');
$events = findEvents($word);

$title = 'Campus Events';
require __DIR__ . '/header.php';
?>
    <form method="get">
      <p><label for="word">Search for a title:</label>
        <input type="search" id="word" name="word" value="<?= e($word) ?>"></p>
    </form>
    <section class="events">
      <h2>Events: <?= count($events) ?></h2>
<?php foreach ($events as $event): ?>
      <article>
        <h3><a href="event.php?id=<?= $event['id'] ?>"><?=
          e($event['title']) ?></a></h3>
        <p><?= e(indiaTime($event['starts_at'])) ?>, <?= e($event['venue']) ?>.
          <strong><?= e(seatsText($event)) ?></strong></p>
      </article>
<?php endforeach; ?>
    </section>
<?php
require __DIR__ . '/footer.php';
