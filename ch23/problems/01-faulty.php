<?php
require __DIR__ . '/../demo/common.php';
$site = input($_GET, 'site');
?>
<p><a href="<?= e($site) ?>">Open the home page of the student</a></p>
