<?php
declare(strict_types=1);
require __DIR__ . '/common.php';
require __DIR__ . '/store.php';

$open = array_filter(events(), fn (array $e): bool =>
    $e['status'] === 'open' && $e['capacity'] !== 0);
$fields = ['name', 'roll_no', 'email', 'mobile', 'event_id', 'remark', 'rules'];
$values = [];
foreach ($fields as $field) {
    $values[$field] = input($_POST, $field);
}
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    checkToken();
    if ($values['name'] === '' || mb_strlen($values['name']) > 80) {
        $errors['name'] = 'Enter your name, with at most 80 characters.';
    }
    if (!preg_match('/^[A-Z]{2}-\d{3}$/D', $values['roll_no'])) {
        $errors['roll_no'] = 'Two capital letters, a hyphen and three digits';
    }
    if (!filter_var($values['email'], FILTER_VALIDATE_EMAIL)
        || mb_strlen($values['email']) > 120) {
        $errors['email'] = 'Enter an address such as name@example.edu.';
    }
    if ($values['mobile'] !== '' && !preg_match('/^[6-9]\d{9}$/D', $values['mobile'])) {
        $errors['mobile'] = 'Ten digits, beginning with 6, 7, 8 or 9';
    }
    $ids = array_map(strval(...), array_column($open, 'id'));
    if (!in_array($values['event_id'], $ids, true)) {
        $errors['event_id'] = 'Select an event.';
    }
    if (mb_strlen($values['remark']) > 200) {
        $errors['remark'] = 'Write at most 200 characters.';
    }
    if ($values['rules'] !== 'yes') {
        $errors['rules'] = 'Read the rules and tick the box.';
    }
    if ($errors === []) {
        $new = [...$values, 'event_id' => (int) $values['event_id']];
        unset($new['rules']);
        $refusal = addRegistration($new);
        if ($refusal === '') {
            $_SESSION['message'] = 
                'You are registered. Thank you, ' . $values['name'] . '.';
            go('index.php');
        }
        $errors['event_id'] = $refusal;
    }
    http_response_code(422);
}

function message(array $errors, string $field, string $id): string
{
    $text = e($errors[$field] ?? '');
    return "<span class=\"error\" id=\"$id-error\">$text</span>";
}

$title = 'Register for an Event';
$script = 'register.js';
require __DIR__ . '/header.php';
?>
    <form method="post">
      <input type="hidden" name="token" value="<?= e(token()) ?>">
      <fieldset>
        <legend>Student</legend>
        <p><label for="name">Name:</label>
          <input id="name" name="name" maxlength="80" autocomplete="name" required
                 aria-describedby="name-error" value="<?= e($values['name']) ?>">
          <?= message($errors, 'name', 'name') ?></p>
        <p><label for="roll">Roll number:</label>
          <input id="roll" name="roll_no" required pattern="[A-Z]{2}-[0-9]{3}"
                 title="Two capital letters, a hyphen and three digits"
                 aria-describedby="roll-error" value="<?= e($values['roll_no']) ?>">
          <?= message($errors, 'roll_no', 'roll') ?></p>
        <p><label for="email">Email:</label>
          <input type="email" id="email" name="email" maxlength="120"
                 autocomplete="email" required
                 aria-describedby="email-error" value="<?= e($values['email']) ?>">
          <?= message($errors, 'email', 'email') ?></p>
        <p><label for="mobile">Mobile (optional):</label>
          <input type="tel" id="mobile" name="mobile" pattern="[6-9][0-9]{9}"
                 title="Ten digits, beginning with 6, 7, 8 or 9"
                 aria-describedby="mobile-error" value="<?= e($values['mobile']) ?>">
          <?= message($errors, 'mobile', 'mobile') ?></p>
      </fieldset>
      <fieldset>
        <legend>Event</legend>
        <p><label for="event">Event:</label>
          <select id="event" name="event_id" required aria-describedby="event-error">
            <option value="">Select an event</option>
<?php foreach ($open as $event): ?>
            <option value="<?= $event['id'] ?>"<?=
              $values['event_id'] === (string) $event['id'] ? ' selected' : '' ?>><?=
              e($event['title'] . ' (' . seatsText($event) . ')') ?></option>
<?php endforeach; ?>
          </select>
          <?= message($errors, 'event_id', 'event') ?></p>
        <p><label for="remark">Remark (optional):</label>
          <textarea id="remark" name="remark" rows="2" cols="35" maxlength="200"
                    aria-describedby="remark-error"><?=
            e($values['remark']) ?></textarea>
          <?= message($errors, 'remark', 'remark') ?></p>
      </fieldset>
      <p><label><input type="checkbox" id="rules" name="rules" value="yes" required
                       aria-describedby="rules-error">
          I have read the <a href="index.php#rules">rules</a></label>
        <?= message($errors, 'rules', 'rules') ?></p>
      <p><button>Register</button></p>
    </form>
<?php
require __DIR__ . '/footer.php';
