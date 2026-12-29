<?php
declare(strict_types=1);
require __DIR__ . '/vendor/autoload.php';

use Monolog\Handler\StreamHandler;
use Monolog\Level;
use Monolog\Logger;

date_default_timezone_set('Asia/Kolkata');
$log = new Logger('campus');
$log->pushHandler(new StreamHandler(__DIR__ . '/app.log', Level::Info));

$log->debug('This level is not stored');
$log->info('Event saved', ['id' => 7]);
$log->warning('Wrong password', ['email' => 'asha@example.edu']);
