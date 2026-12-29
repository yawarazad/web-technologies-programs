<?php
function isPalindrome(string $text): bool
{
    $letters = strtolower(preg_replace('/[^a-z0-9]/i', '', $text));
    return $letters !== '' && $letters === strrev($letters);
}

foreach (['Was it a car or a cat I saw?', 'Web Technologies'] as $text) {
    echo $text, "\n";
    echo '  characters: ', strlen($text), ', words: ', str_word_count($text),
        ', vowels: ', preg_match_all('/[aeiou]/i', $text), "\n";
    echo '  reversed: ', strrev($text), "\n";
    echo '  palindrome: ', isPalindrome($text) ? 'yes' : 'no', "\n";
}
