<?php
declare(strict_types=1);

namespace App;

require_once __DIR__ . '/../examples/students/src/HttpError.php';
require_once __DIR__ . '/../examples/students/src/Router.php';

class RedirectingRouter extends Router
{
    public function redirect(string $from, string $to): void
    {
        $this->get($from, function () use ($to): string {
            header('Location: ' . $to, true, 301);
            return '';
        });
    }
}

$router = new RedirectingRouter();
$router->redirect('/list', '/');
$router->dispatch('GET', '/list?x=1');
echo http_response_code() ?: 'no status', "\n";
