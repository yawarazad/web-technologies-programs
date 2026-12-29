<?php
declare(strict_types=1);

use App\Controllers\StudentController;
use App\HttpError;
use App\Models\StudentList;
use App\Router;
use App\View;

require __DIR__ . '/../vendor/autoload.php';

$students = new StudentController(new StudentList(__DIR__ . '/../data/students.csv'));

$router = new Router();
$router->get('/', $students->index(...));
$router->get('/students/{roll}', $students->show(...));

try {
    echo $router->dispatch($_SERVER['REQUEST_METHOD'], $_SERVER['REQUEST_URI']);
} catch (HttpError $error) {
    http_response_code($error->getCode());
    echo View::render('error', ['title' => 'Error', 'message' => $error->getMessage()]);
}
