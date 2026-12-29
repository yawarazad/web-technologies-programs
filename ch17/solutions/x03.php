<?php
declare(strict_types=1);

function countFile(string $path): array
{
    $text = file_get_contents($path);
    return ['lines' => $text === '' ? 0 : substr_count(rtrim($text, "\n"), "\n") + 1,
            'words' => count(preg_split('/\s+/u', $text, flags: PREG_SPLIT_NO_EMPTY)),
            'characters' => mb_strlen($text)];
}
echo implode(' ', countFile(__DIR__ . '/../examples/notes/unit1.txt')), "\n";
