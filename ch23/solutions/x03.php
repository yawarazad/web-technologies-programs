<?php
declare(strict_types=1);

// Exercise 3: php x03.php https://example.org/
const EXPECTED = ['content-security-policy', 'x-content-type-options',
    'referrer-policy', 'strict-transport-security'];

$url = $argv[1] ?? '';
if (!preg_match('/^https?:\/\//', $url)) {
    exit("Usage: php x03.php URL\n");
}
$context = stream_context_create(['http' => ['method' => 'HEAD', 'timeout' => 10,
    'ignore_errors' => true, 'follow_location' => 0]]);
$lines = get_headers($url, true, $context);
if ($lines === false) {
    exit("The page cannot be read.\n");
}
$names = array_map(strtolower(...), array_filter(array_keys($lines), is_string(...)));
foreach (EXPECTED as $name) {
    echo in_array($name, $names, true) ? 'present ' : 'MISSING ', $name, "\n";
}
