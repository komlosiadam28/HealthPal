<?php

class Router
{
    private $routes = [];
    private $errorCodes = ["404" => "404-es hiba: A keresett oldal nem található"];

    public function addRoute($method, $path, $handler, $page = '', $pageExtension = '', $title = '', $h1 = '', $description = '', $keywords = '')
    {
        $this->routes[] = [
            'method' => strtoupper($method),
            'path' => $this->normalizePath($path),
            'handler' => $handler,
            'page' => $page,
            'pageExtension' => $pageExtension,
            'title' => $title,
            'h1' => $h1,
            'description' => $description,
            'keywords' => $keywords,
        ];
    }

    public function dispatch(): void
    {
        $requestedMethod = strtoupper($_SERVER['REQUEST_METHOD']);
        $requestedPath = $this->normalizePath(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));
    
        foreach ($this->routes as $route) {
            if ($route['method'] === $requestedMethod && $route['path'] === $requestedPath) {
                if (is_callable($route['handler'])) {
                    // A változókat átadjuk a handler-nek
                    $controller = $route['handler'][0];
                    $action = $route['handler'][1];
                    call_user_func([$controller, $action], $route);
                } elseif (is_string($route['handler'])) {
                    require_once(ROOT_PATH . $route['handler']);
                } else {
                    throw new Exception("Érvénytelen handler típus.");
                }
                return;
            }
        }
    
        // 404-es válasz kezelés
        http_response_code(404);
        $route['description'] = "A keresett oldal nem található. Kérjük, ellenőrizze a linket, vagy térjen vissza a főoldalra.";
        $route['keywords'] = "";
        $route['title'] = http_response_code() . " - A keresett oldal nem található";
        $route['h1'] = isset($this->errorCodes[http_response_code()]) ? $this->errorCodes[http_response_code()] : "Ismeretlen hiba: " . http_response_code();
        require_once(ROOT_PATH . "core/views/layouts/error.php");
    }
    

    private function normalizePath($path)
    {
        return rtrim($path, '/') ?: '/';
    }
}

?>