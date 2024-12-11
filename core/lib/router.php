<?php
require_once(ROOT_PATH . 'core/controllers/GuestController.php');

class Router {
    private $routes = [];

    public function addRoute($method, $path, $handler) {
        $this->routes[] = [
            'method' => strtoupper($method),
            'path' => $this->normalizePath($path),
            'handler' => $handler,
        ];
    }

    public function dispatch(): void {
        $requestedMethod = strtoupper($_SERVER['REQUEST_METHOD']);
        $requestedPath = $this->normalizePath(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));

        foreach ($this->routes as $route) {
            if ($route['method'] === $requestedMethod && $route['path'] === $requestedPath) {
                if (is_callable($route['handler'])) {
                    call_user_func($route['handler']);
                } elseif (is_string($route['handler'])) {
                    require_once(ROOT_PATH . $route['handler']);
                } else {
                    throw new Exception("Érvénytelen handler típus.");
                }
                return;
            }
        }

        http_response_code(404);
        require_once(ROOT_PATH . "core/views/pages/error/404.html");
    }

    private function normalizePath($path) {
        return rtrim($path, '/') ?: '/';
    }
}

?>