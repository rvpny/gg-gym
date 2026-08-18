<?php

namespace App\Core;

class Router
{
    private array $routes = [];
    private array $namedRoutes = [];
    private string $basePath = '';

    public function __construct()
    {
        $this->detectBasePath();
    }

    private function detectBasePath(): void
    {
        $scriptName = $_SERVER['SCRIPT_NAME'] ?? '';
        $dir = str_replace('\\', '/', dirname($scriptName));
        $this->basePath = ($dir === '/' || $dir === '.') ? '' : rtrim($dir, '/');
    }

    public function getBasePath(): string
    {
        return $this->basePath;
    }

    public function get(string $path, array|callable $handler, array $middlewares = []): void
    {
        $this->addRoute('GET', $path, $handler, $middlewares);
    }

    public function post(string $path, array|callable $handler, array $middlewares = []): void
    {
        $this->addRoute('POST', $path, $handler, $middlewares);
    }

    public function any(string $path, array|callable $handler, array $middlewares = []): void
    {
        $this->addRoute('ANY', $path, $handler, $middlewares);
    }

    private function addRoute(string $method, string $path, array|callable $handler, array $middlewares): void
    {
        $pattern = preg_replace('/\{([a-zA-Z0-9_]+)\}/', '(?P<$1>[^/]+)', $path);
        $pattern = '#^' . rtrim($pattern, '/') . '$#';

        $this->routes[] = [
            'method'      => $method,
            'path'        => $path,
            'pattern'     => $pattern,
            'handler'     => $handler,
            'middlewares' => $middlewares,
        ];
    }

    public function dispatch(): void
    {
        $requestMethod = $_SERVER['REQUEST_METHOD'] ?? 'GET';
        $requestUri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);

        // Strip basePath from requestUri if present
        if ($this->basePath !== '' && str_starts_with($requestUri, $this->basePath)) {
            $requestUri = substr($requestUri, strlen($this->basePath));
        }

        $requestUri = '/' . trim($requestUri, '/');
        if ($requestUri === '') {
            $requestUri = '/';
        }

        foreach ($this->routes as $route) {
            if ($route['method'] !== 'ANY' && $route['method'] !== $requestMethod) {
                continue;
            }

            $matches = [];
            if (preg_match($route['pattern'], $requestUri, $matches) || ($route['path'] === '/' && $requestUri === '/')) {
                // Run middlewares
                foreach ($route['middlewares'] as $middlewareClass) {
                    if (class_exists($middlewareClass)) {
                        $middleware = new $middlewareClass();
                        if (method_exists($middleware, 'handle')) {
                            $middleware->handle();
                        }
                    }
                }

                // Filter named parameters
                $params = array_filter($matches, fn($key) => !is_numeric($key), ARRAY_FILTER_USE_KEY);

                // Call handler
                $handler = $route['handler'];

                if (is_callable($handler)) {
                    call_user_func_array($handler, $params);
                    return;
                }

                if (is_array($handler) && count($handler) === 2) {
                    [$class, $method] = $handler;
                    if (class_exists($class)) {
                        $controller = new $class();
                        if (method_exists($controller, $method)) {
                            call_user_func_array([$controller, $method], $params);
                            return;
                        }
                    }
                }
            }
        }

        // 404 Not Found
        http_response_code(404);
        if (file_exists(dirname(__DIR__) . '/Views/errors/404.php')) {
            View::render('errors/404', ['title' => '404 - Halaman Tidak Ditemukan']);
        } else {
            echo "<h1>404 Not Found</h1><p>Halaman yang Anda cari tidak ditemukan.</p>";
        }
    }
}
