<?php
declare(strict_types=1);

use App\Controllers\EventController;
use App\HttpError;
use App\Models\EventRepository;
use App\Router;
use App\View;

require __DIR__ . '/../vendor/autoload.php';

try {
    $config = require __DIR__ . '/../config.php';
    $db = new PDO($config['dsn'], $config['user'], $config['password'], [
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ]);
    $events = new EventController(new EventRepository($db));

    $router = new Router();
    $router->get('/', $events->index(...));
    $router->get('/events/{id}', $events->show(...));
    $router->get('/events-json', $events->json(...));
    echo $router->dispatch($_SERVER['REQUEST_METHOD'], $_SERVER['REQUEST_URI']);
} catch (HttpError $error) {
    http_response_code($error->getCode());
    echo View::render('error', ['title' => 'Error', 'message' => $error->getMessage()]);
} catch (Throwable $error) {
    error_log((string) $error);
    http_response_code(500);
    echo View::render('error',
        ['title' => 'Error', 'message' => 'Please try again later.']);
}
