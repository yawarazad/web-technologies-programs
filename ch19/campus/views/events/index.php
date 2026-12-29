    <form method="get" action="/">
      <p><label for="word">Search for a title:</label>
        <input type="search" id="word" name="word" value="<?= e($word) ?>"></p>
    </form>
    <section class="events">
      <h2>Events: <?= count($events) ?></h2>
<?php foreach ($events as $event): ?>
      <article>
        <h3><a href="/events/<?= $event->id ?>"><?= e($event->title) ?></a></h3>
        <p><?= e($event->indiaTime()) ?>, <?= e($event->venue) ?>.
          <strong><?= e($event->seatsText()) ?></strong></p>
      </article>
<?php endforeach; ?>
    </section>
