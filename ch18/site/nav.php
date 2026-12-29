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
