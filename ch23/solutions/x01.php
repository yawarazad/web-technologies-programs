<?php
declare(strict_types=1);

// Exercise 1: the text is escaped, and the colour is taken only from a list.
$text = is_string($_GET['text'] ?? null) ? $_GET['text'] : '';
$colours = ['red', 'green', 'blue'];
$colour = in_array($_GET['colour'] ?? '', $colours, true) ? $_GET['colour'] : 'blue';
?>
<p style="color: <?= $colour ?>"><?= htmlspecialchars($text) ?></p>
