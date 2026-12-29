    <nav>
      <a href="index.php">Home</a> <a href="register.php">Register</a>
<?php if (!isset($_SESSION['user'])): ?>
      <a href="login.php">Log in</a>
<?php else: ?>
      <a href="registrations.php">My registrations</a>
      <form method="post" action="logout.php">
        <input type="hidden" name="token" value="<?= e(token()) ?>">
        <button>Log out <?= e($_SESSION['user']['name']) ?></button>
      </form>
<?php endif; ?>
    </nav>
