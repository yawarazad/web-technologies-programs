# Forms, Files and Sessions in PHP: Online Programs

These programs continue Section 17.12.

### Program 17.5 Copying a File with Line Numbers

**Problem.** Copy a text file. Each line of the copy begins with its number. Display the number of lines and compare the sizes.

```php
<?php
declare(strict_types=1);

function copyWithNumbers(string $from, string $to): int
{
    $in = @fopen($from, 'r');                        // @: no warning, tested below
    if ($in === false) {
        throw new RuntimeException('The file cannot be read');
    }
    $out = fopen($to, 'w');
    $number = 0;
    while (($line = fgets($in)) !== false) {
        $number++;
        fwrite($out, sprintf("%3d  %s\n", $number, rtrim($line, "\r\n")));
    }
    fclose($in);
    fclose($out);
    return $number;
}

$from = __DIR__ . '/poem.txt';
$to = __DIR__ . '/poem-copy.txt';
file_put_contents($from, "First line\n\nThird line");
echo copyWithNumbers($from, $to), " lines copied\n";
echo file_get_contents($to);
echo filesize($from), ' and ', filesize($to), " bytes\n";
unlink($from);
unlink($to);

try {
    copyWithNumbers($from, $to);
} catch (RuntimeException $error) {
    echo $error->getMessage(), "\n";
}
```

**Output**

```text
3 lines copied
  1  First line
  2  
  3  Third line
22 and 38 bytes
The file cannot be read
```

**Explanation.** The file is read line by line, so even a very large file needs little memory. For an unchanged copy, the function `copy` is sufficient. `fopen` returns `false` if the file cannot be opened, which is tested first.

### Program 17.6 Guest Book

**Problem.** Visitors can enter a name and a message. All messages are stored in a file and displayed, the newest first.

```php
<?php
declare(strict_types=1);
const BOOK = __DIR__ . '/storage/guestbook.txt';     // outside the web folder in a real site

function e(string $text): string
{
    return htmlspecialchars($text);
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = is_string($_POST['name'] ?? null) ? trim($_POST['name']) : '';
    $text = is_string($_POST['text'] ?? null) ? trim($_POST['text']) : '';
    if ($name === '' || $text === '' || mb_strlen($name) > 40 || mb_strlen($text) > 500) {
        $error = 'Enter a name (at most 40 characters) and a message (at most 500).';
        http_response_code(422);
    } else {
        $line = json_encode(['name' => $name, 'text' => $text], JSON_THROW_ON_ERROR);
        file_put_contents(BOOK, $line . "\n", FILE_APPEND | LOCK_EX);
        header('Location: s06.php', true, 303);
        exit;
    }
}
$lines = is_file(BOOK) ? file(BOOK, FILE_IGNORE_NEW_LINES) : [];
$entries = array_map(fn (string $l): array => json_decode($l, true), array_reverse($lines));
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Guest Book</title>
</head>
<body>
  <h1>Guest Book</h1>
  <p role="alert"><?= e($error) ?></p>
  <form method="post">
    <p><label>Name: <input name="name" maxlength="40" value="<?= e($name ?? '') ?>"></label></p>
    <p><label>Message:<br>
      <textarea name="text" rows="3" cols="35" maxlength="500"><?= e($text ?? '') ?></textarea></label></p>
    <button>Write</button>
  </form>
<?php foreach ($entries as $entry): ?>
  <h2><?= e($entry['name']) ?></h2>
  <p><?= nl2br(e($entry['text'])) ?></p>
<?php endforeach; ?>
</body>
</html>
```

**Browser View** (after two entries)

![The form of the guest book and two entries, the newer one by Imran above the older one by Asha](figures/s06.png)

**Explanation.** Each entry is stored as one line in JSON. Line breaks in a message are encoded by JSON, so an entry always occupies exactly one line. `FILE_APPEND` with `LOCK_EX` adds the line without disturbing other requests. `nl2br` is applied **after** `e`, because it inserts the element `br`.
