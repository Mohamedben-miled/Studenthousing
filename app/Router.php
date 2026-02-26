<?php

declare(strict_types=1);

namespace App;

class Router
{
    private array $routes = [];
    private array $namedRoutes = [];

    public function get(string $path, array $handler, ?string $name = null): self
    {
        return $this->add('GET', $path, $handler, $name, []);
    }

    public function post(string $path, array $handler, ?string $name = null): self
    {
        return $this->add('POST', $path, $handler, $name, []);
    }

    private function add(string $method, string $path, array $handler, ?string $name, array $middleware): self
    {
        $pattern = $this->pathToRegex($path);
        $this->routes[] = [
            'method' => $method,
            'path' => $path,
            'pattern' => $pattern,
            'handler' => $handler,
            'middleware' => $middleware,
        ];
        if ($name !== null) {
            $this->namedRoutes[$name] = ['path' => $path, 'method' => $method];
        }
        return $this;
    }

    public function middleware(string ...$middleware): self
    {
        if (empty($this->routes)) {
            throw new \RuntimeException('middleware() must be chained after a route definition');
        }
        $last = array_key_last($this->routes);
        foreach ($middleware as $m) {
            if (strpos($m, ':') !== false) {
                [$class, $param] = explode(':', $m, 2);
                $this->routes[$last]['middleware'][] = [$class, $param];
            } else {
                $this->routes[$last]['middleware'][] = [$m, null];
            }
        }
        return $this;
    }

    private function pathToRegex(string $path): string
    {
        $path = preg_replace('/\{([a-zA-Z_]+)\}/', '(?P<$1>[^/]+)', $path);
        return '#^' . $path . '$#';
    }

    public function dispatch(string $method, string $uri): void
    {
        $uri = parse_url($uri, PHP_URL_PATH) ?: '/';
        $uri = rtrim($uri, '/') ?: '/';

        foreach ($this->routes as $route) {
            if ($route['method'] !== $method) continue;
            if (preg_match($route['pattern'], $uri, $matches)) {
                foreach ($route['middleware'] ?? [] as $m) {
                    [$class, $param] = $m;
                    if ($param !== null) {
                        $class::handle($param);
                    } else {
                        $class::handle();
                    }
                }
                $params = array_filter($matches, 'is_string', ARRAY_FILTER_USE_KEY);
                [$class, $methodName] = $route['handler'];
                $controller = new $class();
                $controller->{$methodName}(...array_values($params));
                return;
            }
        }

        http_response_code(404);
        echo '404 Not Found';
    }

    public function url(string $name, array $params = []): string
    {
        if (!isset($this->namedRoutes[$name])) {
            throw new \InvalidArgumentException("Route name '{$name}' not found.");
        }
        $path = $this->namedRoutes[$name]['path'];
        foreach ($params as $key => $value) {
            $path = str_replace('{' . $key . '}', (string) $value, $path);
        }
        return $path;
    }
}
