<?php
declare(strict_types=1);

use App\Models\Subject;

spl_autoload_register(function (string $class): void {
    $path = str_replace(['App\\', '\\'], ['', '/'], $class);
    echo "Loading $path.php\n";
    require __DIR__ . "/autoload/$path.php";
});

$php = new Subject('PHP');
$sql = new Subject('SQL');                           // already loaded
echo $php->name, ' ', $sql->name, ' ', Subject::class, "\n";
