<?php

declare(strict_types=1);

namespace App;

use App\Controller\AppController;

final class Routing
{
    private array $routes = [];

    public function get(string $path, string $controller, string $action): void
    {
        $this->add('GET', $path, $controller, $action);
    }

    public function post(string $path, string $controller, string $action): void
    {
        $this->add('POST', $path, $controller, $action);
    }

    public function getRegex(string $pattern, string $controller, string $action): void
    {
        $this->routes[] = [
            'method' => 'GET',
            'pattern' => $pattern,
            'controller' => $controller,
            'action' => $action,
            'hasId' => false,
        ];
    }

    private function add(string $method, string $path, string $controller, string $action): void
    {
        $this->routes[] = [
            'method' => $method,
            'pattern' => $this->createPattern($path),
            'controller' => $controller,
            'action' => $action,
            'hasId' => str_contains($path, '{id}'),
        ];
    }

    private function createPattern(string $path): string
    {
        $parts = explode('/', $path);

        foreach ($parts as &$part) {
            if (str_starts_with($part, '{') && str_ends_with($part, '}')) {
                $name = trim($part, '{}');
                $part = '(?P<' . $name . '>[^/]+)';
                continue;
            }

            $part = preg_quote($part, '~');
        }
        unset($part);

        return '~^' . implode('/', $parts) . '$~';
    }

    public function dispatch(string $method, string $uri): int
    {
        $path = parse_url($uri, PHP_URL_PATH) ?: '/';

        foreach ($this->routes as $route) {
            if ($route['method'] !== $method) {
                continue;
            }

            if (!preg_match($route['pattern'], $path, $matches)) {
                continue;
            }

            $params = [];
            foreach ($matches as $key => $value) {
                if (is_string($key)) {
                    $params[$key] = $value;
                }
            }

            if ($route['hasId']) {
                $rawId = $params['id'] ?? '';
                if (!ctype_digit($rawId) || (int) $rawId <= 0) {
                    return 400;
                }
                $params['id'] = (int) $rawId;
            }

            $controllerClass = $route['controller'];
            $controller = new $controllerClass();

            if (!$controller instanceof AppController) {
                throw new \RuntimeException('Invalid controller');
            }

            $controller->{$route['action']}(...$params);

            return 200;
        }

        return 404;
    }
}
