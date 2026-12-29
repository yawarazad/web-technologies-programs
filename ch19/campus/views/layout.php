<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($title) ?> - Example College</title>
  <link rel="stylesheet" href="/style.css">
</head>
<body>
  <header>
    <h1><?= e($title) ?></h1>
    <nav><a href="/">Home</a></nav>
  </header>
  <main>
<?= $content ?>
  </main>
  <footer>
    <p>Questions: <a href="mailto:events@example.edu">events@example.edu</a></p>
  </footer>
</body>
</html>
