<?php
$greetings = ['en' => 'Welcome', 'hi' => 'स्वागत है'];

$new = $_GET['lang'] ?? '';
if (is_string($new) && isset($greetings[$new])) {
    setcookie('lang', $new, [
        'expires' => time() + 30 * 24 * 60 * 60,     // 30 days
        'path' => '/', 'httponly' => true, 'samesite' => 'Lax',
    ]);
    header('Location: e07.php', true, 303);
    exit;
}

$lang = $_COOKIE['lang'] ?? 'en';
if (!is_string($lang) || !isset($greetings[$lang])) {
    $lang = 'en';
}
?>
<!DOCTYPE html>
<html lang="<?= $lang ?>">
<head>
  <meta charset="utf-8">
  <title><?= $greetings[$lang] ?></title>
</head>
<body>
  <h1><?= $greetings[$lang] ?></h1>
  <p><a href="?lang=en" lang="en">English</a>
    <a href="?lang=hi" lang="hi">हिन्दी</a></p>
</body>
</html>
