<?php
// ... the password was correct
header('Location: ' . ($_GET['next'] ?? 'home.php'));
