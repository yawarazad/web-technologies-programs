<?php
declare(strict_types=1);

function copyWithNumbers(string $from, string $to): int
{
    $in = @fopen($from, 'r');                        // @: no warning, tested below
    if ($in === false) {
        throw new RuntimeException('The file cannot be read');
    }
    $out = fopen($to, 'w');
    $number = 0;
    while (($line = fgets($in)) !== false) {
        $number++;
        fwrite($out, sprintf("%3d  %s\n", $number, rtrim($line, "\r\n")));
    }
    fclose($in);
    fclose($out);
    return $number;
}

$from = __DIR__ . '/poem.txt';
$to = __DIR__ . '/poem-copy.txt';
file_put_contents($from, "First line\n\nThird line");
echo copyWithNumbers($from, $to), " lines copied\n";
echo file_get_contents($to);
echo filesize($from), ' and ', filesize($to), " bytes\n";
unlink($from);
unlink($to);

try {
    copyWithNumbers($from, $to);
} catch (RuntimeException $error) {
    echo $error->getMessage(), "\n";
}
