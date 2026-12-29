<?php
declare(strict_types=1);

namespace App;

use Closure;

class Router
{
    private array $routes = [];

    public function get(string $path, Closure $action): void
    {
        $this->routes[] = ['GET', $path, $action];
    }

    public function post(string $path, Closure $action): void
    {
        $this->routes[] = ['POST', $path, $action];
    }

    public function dispatch(string $method, string $uri): string
    {
        $path = strtok($uri, '?');                   // without the query
        $pathFound = false;
        foreach ($this->routes as [$routeMethod, $routePath, $action]) {
            $pattern = preg_replace('/\{(\w+)\}/', '(?<$1>[^/]+)', $routePath);
            if (!preg_match("#^$pattern$#D", $path, $found)) {
                continue;
            }
            $pathFound = true;
            if ($routeMethod === $method) {
                $values = array_filter($found, is_string(...), ARRAY_FILTER_USE_KEY);
                return $action(...array_map(rawurldecode(...), $values));
            }
        }
        throw $pathFound
            ? new HttpError('This method is not permitted.', 405)
            : new HttpError('This page does not exist.', 404);
    }
}
