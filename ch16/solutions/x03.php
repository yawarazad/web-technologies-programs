<?php
function countWords(string $text): array
{
    preg_match_all('/\p{L}[\p{L}\p{M}]*/u', mb_strtolower($text), $found);
    $counts = array_count_values($found[0]);
    arsort($counts);
    return $counts;
}
foreach (countWords('The page is short. The style of the page is plain.') as $word => $n) {
    echo "$word $n\n";
}
