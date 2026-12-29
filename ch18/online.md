# PHP with MySQL: Online Programs

These programs continue Section 18.11. The file `edit-event.php` belongs to the case study of Section 18.10.

### Program 18.5 Login with a Table

**Problem.** A user logs in with a user name and a password that are stored in a table, and logs out.

**Method.** The table contains only the hash value of the password. The program fetches the row of the user name and checks the password with `password_verify`.

```sql
CREATE TABLE college.accounts (
  username      VARCHAR(30)  PRIMARY KEY,
  password_hash VARCHAR(255) NOT NULL
);
```

**The login page `login.php`**

```php
<?php
declare(strict_types=1);
require __DIR__ . '/common.php';
session_start(['cookie_httponly' => true, 'cookie_samesite' => 'Lax']);

$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $find = db()->prepare('SELECT * FROM accounts WHERE username = ?');
    $find->execute([input($_POST, 'username')]);
    $account = $find->fetch();
    $password = $_POST['password'] ?? '';
    if ($account && is_string($password)
        && password_verify($password, $account['password_hash'])) {
        session_regenerate_id(true);
        $_SESSION['username'] = $account['username'];
        go('home.php');
    }
    $message = 'The user name or password is wrong.';
}

$title = 'Log In';
require __DIR__ . '/header.php';
?>
<p class="error"><?= e($message) ?></p>
<form method="post">
  <label>User name: <input name="username" required></label>
  <label>Password: <input type="password" name="password" required></label>
  <button>Log in</button>
</form>
<?php
require __DIR__ . '/footer.php';
```

**The page for logged-in users, `home.php`**

```php
<?php
declare(strict_types=1);
require __DIR__ . '/common.php';
session_start(['cookie_httponly' => true, 'cookie_samesite' => 'Lax']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {         // the Log out button
    $_SESSION = [];
    session_destroy();
}
if (!isset($_SESSION['username'])) {
    go('login.php');
}

$title = 'Welcome, ' . $_SESSION['username'];
require __DIR__ . '/header.php';
?>
<form method="post"><button>Log out</button></form>
<?php
require __DIR__ . '/footer.php';
```

**Explanation.** The query contains only the user name. The password cannot be compared in SQL, because each hash value contains a different salt. The message is the same for a wrong name and a wrong password. `session_regenerate_id` gives the session a new number after the login (Section 17.10). An attack such as `' OR '1'='1` in the box for the name finds no account.

### Program 18.6 Creating an Account

**Problem.** A visitor creates an account for Program 18.5. The user name must be new, and the password must have at least 10 characters.

```php
<?php
declare(strict_types=1);
require __DIR__ . '/common.php';

$name = strtolower(input($_POST, 'username'));
$password = $_POST['password'] ?? '';
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!preg_match('/^[a-z][a-z0-9]{2,29}$/D', $name)) {
        $errors[] = 'The name has 3 to 30 letters or digits, first a letter.';
    }
    if (!is_string($password) || mb_strlen($password) < 10 || strlen($password) > 72) {
        $errors[] = 'The password needs 10 to 72 characters.';
    } elseif ($password !== ($_POST['repeated'] ?? '')) {
        $errors[] = 'The two passwords are different.';
    }
    if ($errors === []) {
        try {
            db()->prepare('INSERT INTO accounts (username, password_hash)
                           VALUES (?, ?)')
                ->execute([$name, password_hash($password, PASSWORD_DEFAULT)]);
            go('login.php');
        } catch (PDOException $error) {
            if ($error->errorInfo[1] !== 1062) {
                throw $error;
            }
            $errors[] = 'This user name is already used.';
        }
    }
    http_response_code(422);
}

$title = 'Create an Account';
require __DIR__ . '/header.php';
foreach ($errors as $message): ?>
<p class="error"><?= e($message) ?></p>
<?php endforeach; ?>
<form method="post">
  <label>User name:
    <input name="username" value="<?= e($name) ?>"
      autocomplete="username" required></label>
  <label>Password:
    <input type="password" name="password" autocomplete="new-password" required></label>
  <label>Password again:
    <input type="password" name="repeated" autocomplete="new-password" required></label>
  <button>Create</button>
</form>
<?php
require __DIR__ . '/footer.php';
```

**Browser View** (after an attempt with a name that is already used)

![The form with the name asha and the message This user name is already used](figures/sign-up.png)

**Explanation.** The password is not changed by `trim`, because spaces can be a part of it. It is never written back into the form. The primary key prevents two accounts with the same name. `password_hash` uses only the first 72 bytes of a password, so longer passwords are refused.

### The File edit-event.php

```php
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
```

**Browser View**

![The form Change an Event with title, venue, time, capacity, category and status of the Web Design Workshop](figures/edit-event.png)

**Explanation.** The three possible states of the page are a new form, a form with the data of an event, and a form with errors. The input of `datetime-local` has no time zone. `createFromFormat` therefore receives the zone `Asia/Kolkata`, and the time is converted to UTC for the database. The comparison with the original text refuses 31 February.
