<?php
function e(string $text): string
{
    return htmlspecialchars($text);
}

$name = '<script>alert("x")</script>';
echo e($name), "\n";
echo e("Asha & Imran's page"), "\n";
echo 'show.php?name=', rawurlencode('Asha & Imran'), "\n";
