<?php
require __DIR__ . '/../demo/common.php';
$site = input($_GET, 'site');
$scheme = strtolower((string) parse_url($site, PHP_URL_SCHEME));
if (!in_array($scheme, ['http', 'https'], true)) {
    http_response_code(400);
    exit('Only addresses with http or https are permitted.');
}
?>
<p><a href="<?= e($site) ?>">Open the home page of the student</a></p>
