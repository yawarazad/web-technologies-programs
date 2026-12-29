# Web Security: Online Problems

These problems continue Section 23.12. The faulty programs are only for tests on your own computer.

### Problem 23.9 Login with SQL Injection

**Faulty program**

```php
<?php
require __DIR__ . '/../demo/common.php';
require __DIR__ . '/db.php';
$email = input($_POST, 'email');
$password = md5(input($_POST, 'password'));
$user = db()->query("SELECT * FROM users
    WHERE email = '$email' AND password = '$password'")->fetch();
echo $user ? 'Welcome, ' . e($user['name']) : 'Wrong password';
```

**Attack.** The attacker enters `asha@example.edu' #` as the email address and any password. In MySQL, `#` makes the rest of the line a comment, so the password is not tested.

**Corrected program**

```php
<?php
require __DIR__ . '/../demo/common.php';
require __DIR__ . '/db.php';
$query = db()->prepare('SELECT * FROM users WHERE email = ?');
$query->execute([input($_POST, 'email')]);
$user = $query->fetch();
if ($user && password_verify(input($_POST, 'password'), $user['password_hash'])) {
    session_regenerate_id(true);
    $_SESSION['user'] = ['roll_no' => $user['roll_no']];
    echo 'Welcome, ', e($user['name']);
} else {
    echo 'The email address or the password is wrong.';
}
```

**Explanation.** The program contains two faults. The input is joined to the SQL statement, and the password is hashed with `md5`, which is too fast and has no salt.

### Problem 23.10 Download of Any File

**Faulty program**

```php
<?php
readfile(__DIR__ . '/notes/' . ($_GET['file'] ?? ''));
```

**Attack.** `?file=../db.php` leaves the folder `notes` and displays the program with its settings. This is called **path traversal**.

**Corrected program**

```php
<?php
$files = ['html' => 'html.txt', 'css' => 'css.txt'];
$name = $files[$_GET['file'] ?? ''] ?? null;
if ($name === null) {
    http_response_code(404);
    exit('This file does not exist.');
}
header('Content-Type: text/plain; charset=utf-8');
readfile(__DIR__ . "/notes/$name");
```

**Explanation.** The user selects a key, and the program determines the file. No part of the path comes from the user.

### Problem 23.11 Price in a Hidden Field

**Faulty program**

```php
<?php
// the form contains <input type="hidden" name="price" value="45000">
$quantity = (int) ($_POST['quantity'] ?? 0);
$price = (int) ($_POST['price'] ?? 0);          // in paise
echo 'To pay: ', number_format($quantity * $price / 100, 2);
```

**Attack.** The attacker changes the hidden field to `1` with the developer tools and pays one paisa for each book. A negative quantity is accepted as well.

**Corrected program**

```php
<?php
$prices = ['C' => 45000, 'PHP' => 52000];       // from the database, in paise
$product = $_POST['product'] ?? '';
$quantity = filter_var($_POST['quantity'] ?? '', FILTER_VALIDATE_INT,
    ['options' => ['min_range' => 1, 'max_range' => 20]]);
if (!isset($prices[$product]) || $quantity === false) {
    http_response_code(422);
    exit('Select a book and a quantity from 1 to 20.');
}
echo 'To pay: ', number_format($quantity * $prices[$product] / 100, 2);
```

**Explanation.** Hidden fields are input of the user. The form sends only the product and the quantity. This fault belongs to *Insecure Design* (A06).

### Problem 23.12 Raw SQL in Laravel

**Faulty program**

```php
$students = User::whereRaw("name = '{$request->input('name')}'")->get();
```

**Attack.** `' OR '1'='1` displays all users. Methods with `Raw` accept SQL and do not protect.

**Corrected program**

```php
$students = User::where('name', $request->string('name'))->get();
```

If raw SQL is necessary, the value is given as a parameter: `whereRaw('name = ?', [$name])`.
