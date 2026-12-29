<?php
// ... the password was correct
$pages = ['home.php', 'marks.php', 'library.php'];
$next = $_GET['next'] ?? '';
header('Location: ' . (in_array($next, $pages, true) ? $next : 'home.php'));
