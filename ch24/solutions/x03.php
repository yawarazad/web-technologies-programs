<?php
declare(strict_types=1);

// Exercise 3: php x03.php FILE    Lists settings that must not be used on a server.
function problems(string $text): array
{
    $settings = [];
    foreach (preg_split('/\R/', $text) as $line) {
        if (preg_match('/^([A-Z_]+)=(.*)$/', trim($line), $m)) {
            $settings[$m[1]] = trim($m[2], '"\' ');
        }
    }
    $problems = [];
    if (($settings['APP_ENV'] ?? '') !== 'production') {
        $problems[] = 'APP_ENV is not production';
    }
    if (strtolower($settings['APP_DEBUG'] ?? '') !== 'false') {
        $problems[] = 'APP_DEBUG is not false';
    }
    if (($settings['APP_KEY'] ?? '') === '') {
        $problems[] = 'APP_KEY is missing';
    }
    if (!str_starts_with($settings['APP_URL'] ?? '', 'https://')) {
        $problems[] = 'APP_URL does not begin with https://';
    }
    if (($settings['DB_USERNAME'] ?? '') === 'root') {
        $problems[] = 'The database user is root';
    }
    return $problems;
}

$file = $argv[1] ?? '';
if (!is_file($file)) {
    exit("Usage: php x03.php FILE\n");
}
$list = problems(file_get_contents($file));
echo $list === [] ? "No problem found\n" : implode("\n", $list) . "\n";
