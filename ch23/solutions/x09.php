<?php
declare(strict_types=1);

// Exercise 9: a policy with a nonce. Only the script with the number is executed.
$nonce = base64_encode(random_bytes(16));
header("Content-Security-Policy: default-src 'self'; script-src 'nonce-$nonce'; "
    . "object-src 'none'; base-uri 'none'");
?>
<!DOCTYPE html>
<html lang="en">
<head><meta charset="utf-8"><title>Nonce</title></head>
<body>
<p id="a">not executed</p>
<p id="b">not executed</p>
<script nonce="<?= $nonce ?>">document.querySelector('#a').textContent = 'executed';</script>
<script>document.querySelector('#b').textContent = 'executed';</script>
</body>
</html>
