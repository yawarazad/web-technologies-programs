<?php
$files = ['html' => 'html.txt', 'css' => 'css.txt'];
$name = $files[$_GET['file'] ?? ''] ?? null;
if ($name === null) {
    http_response_code(404);
    exit('This file does not exist.');
}
header('Content-Type: text/plain; charset=utf-8');
readfile(__DIR__ . "/notes/$name");
