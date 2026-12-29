<?php
$folder = __DIR__ . '/notes';
foreach (scandir($folder) as $name) {
    $path = $folder . '/' . $name;
    if (is_file($path)) {
        echo $name, ': ', filesize($path), " bytes\n";
    }
}
