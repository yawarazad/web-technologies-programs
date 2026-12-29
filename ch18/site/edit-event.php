<?php
declare(strict_types=1);
require __DIR__ . '/common.php';
require __DIR__ . '/model.php';

const CHOICES = ['category' => ['technical', 'cultural', 'sports'],
                 'status' => ['open', 'closed']];
const FORMAT = 'Y-m-d\TH:i';                    // form of datetime-local

needUser('organiser');
$india = new DateTimeZone('Asia/Kolkata');
$utc = new DateTimeZone('UTC');
$id = (int) input($_GET, 'id');
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    checkToken();
    $event = [];
    foreach (['title', 'category', 'venue', 'starts_at', 'capacity', 'status'] as $f) {
        $event[$f] = input($_POST, $f);
    }
    if ($event['title'] === '' || mb_strlen($event['title']) > 120) {
        $errors[] = 'Enter a title of at most 120 characters.';
    }
    if ($event['venue'] === '' || mb_strlen($event['venue']) > 80) {
        $errors[] = 'Enter a place of at most 80 characters.';
    }
    foreach (CHOICES as $f => $permitted) {
        if (!in_array($event[$f], $permitted, true)) {
            $errors[] = "Select the $f from the list.";
        }
    }
    $time = DateTimeImmutable::createFromFormat(FORMAT, $event['starts_at'], $india);
    if ($time === false || $time->format(FORMAT) !== $event['starts_at']) {
        $errors[] = 'Enter the date and the time.';
    }
    if (!preg_match('/^\d{0,5}$/D', $event['capacity'])) {
        $errors[] = 'The capacity is a whole number, or empty for no limit.';
    }
    if ($errors === []) {
        $values = $event;
        $values['starts_at'] = $time->setTimezone($utc)->format('Y-m-d H:i:s');
        $values['capacity'] = $event['capacity'] === '' ? null : (int) $event['capacity'];
        if ($id === 0) {
            run('INSERT INTO events (title, category, venue, starts_at, capacity, status)
                 VALUES (:title, :category, :venue, :starts_at, :capacity, :status)',
                $values);
            $id = (int) db()->lastInsertId();
        } else {
            findEvent($id);                     // refuses an unknown number
            run('UPDATE events SET title = :title, category = :category,
                     venue = :venue, starts_at = :starts_at, capacity = :capacity,
                     status = :status
                 WHERE id = :id', [...$values, 'id' => $id]);
        }
        $_SESSION['message'] = 'The event is saved.';
        go("event.php?id=$id");
    }
    http_response_code(422);
} elseif ($id !== 0) {
    $event = findEvent($id);
    $event['starts_at'] = (new DateTimeImmutable($event['starts_at'], $utc))
        ->setTimezone($india)->format(FORMAT);
} else {
    $event = ['title' => '', 'category' => 'technical', 'venue' => '',
              'starts_at' => '', 'capacity' => '', 'status' => 'open'];
}

$title = $id === 0 ? 'Add an Event' : 'Change an Event';
require __DIR__ . '/header.php';
foreach ($errors as $message): ?>
    <p class="error"><?= e($message) ?></p>
<?php endforeach; ?>
    <form method="post">
      <input type="hidden" name="token" value="<?= e(token()) ?>">
      <p><label for="title">Title:</label>
        <input id="title" name="title" value="<?= e($event['title']) ?>"></p>
      <p><label for="venue">Place:</label>
        <input id="venue" name="venue" value="<?= e($event['venue']) ?>"></p>
      <p><label for="time">Beginning (Indian Standard Time):</label>
        <input type="datetime-local" id="time" name="starts_at"
               value="<?= e($event['starts_at']) ?>"></p>
      <p><label for="capacity">Capacity (empty: no limit):</label>
        <input id="capacity" name="capacity" inputmode="numeric"
               value="<?= e($event['capacity']) ?>"></p>
<?php foreach (CHOICES as $f => $permitted): ?>
      <p><label for="<?= $f ?>"><?= ucfirst($f) ?>:</label>
        <select id="<?= $f ?>" name="<?= $f ?>">
<?php foreach ($permitted as $choice): ?>
          <option<?= $choice === $event[$f] ? ' selected' : '' ?>><?=
            $choice ?></option>
<?php endforeach; ?>
        </select></p>
<?php endforeach; ?>
      <p><button>Save</button></p>
    </form>
<?php
require __DIR__ . '/footer.php';
