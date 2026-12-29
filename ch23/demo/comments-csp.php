<?php
header("Content-Security-Policy: default-src 'self'; object-src 'none'; "
    . "base-uri 'none'; form-action 'self'; frame-ancestors 'none'");
require __DIR__ . '/comments-unsafe.php';
