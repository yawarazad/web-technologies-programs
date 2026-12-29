<?php
declare(strict_types=1);

class Router
{
    private array $routes = [];

    public function add(string $method, string $path, callable $action): void
    {
        $pattern = '#^' . preg_replace('/\{(\w+)\}/', '(?<$1>\d+)', $path) . '$#D';
        $this->routes[] = [$method, $pattern, $action];
    }

    public function run(string $method, string $uri): string
    {
        $path = parse_url($uri, PHP_URL_PATH);
        foreach ($this->routes as [$m, $pattern, $action]) {
            if ($m === $method && preg_match($pattern, (string) $path, $match)) {
                return $action(...array_filter($match, 'is_string', ARRAY_FILTER_USE_KEY));
            }
        }
        http_response_code(404);
        return 'Page not found';
    }
}

$router = new Router();
$router->add('GET', '/', fn () => 'Home');
$router->add('GET', '/books/{id}', fn (string $id) => "Book $id");
echo $router->run($_SERVER['REQUEST_METHOD'], $_SERVER['REQUEST_URI']);
