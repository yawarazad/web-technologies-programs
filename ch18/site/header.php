<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($title) ?> - Example College</title>
  <link rel="stylesheet" href="style.css">
<?php if (isset($script)): ?>
  <script src="<?= e($script) ?>" defer></script>
<?php endif; ?>
</head>
<body>
  <header>
    <h1><?= e($title) ?></h1>
    <nav>
      <a href="index.php">Home</a>
<?php $role = $_SESSION['user']['role'] ?? 'visitor'; ?>
<?php if ($role === 'visitor'): ?>
      <a href="login.php">Log in</a>
<?php else: ?>
<?php if ($role === 'student'): ?>
      <a href="registrations.php">My registrations</a>
<?php else: ?>
      <a href="edit-event.php">Add event</a>
<?php endif; ?>
      <form method="post" action="logout.php">
        <input type="hidden" name="token" value="<?= e(token()) ?>">
        <button>Log out <?= e($_SESSION['user']['name']) ?></button>
      </form>
<?php endif; ?>
    </nav>
  </header>
  <main>
<?php if (isset($_SESSION['message'])): ?>
    <p role="status"><strong><?= e($_SESSION['message']) ?></strong></p>
<?php unset($_SESSION['message']); endif; ?>
