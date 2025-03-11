<?php
$uri = trim($_SERVER['REQUEST_URI'], '/');
$isLoggedIn = $_SESSION["logged_in"] ?? false;

if (!$isLoggedIn) {
    require_once CONTROLLERS_PATH . "GuestController.php";
    $controller = new GuestController();

    if (empty($uri)) {
        $controller->index();
    } else {
        $uriParts = explode('/', $uri);
        $method = $uriParts[0] ?: 'index';
        if (method_exists($controller, $method)) {
            $controller->{$method}();
        } else {
            send404Response("Metódus nem található.");
        }
    }
} else {
    if (empty($uri)) {
        require_once CONTROLLERS_PATH . "ProfilController.php";
        $controller = new ProfilController();
        $controller->index();
        return;
    }

    $uriParts = explode('/', $uri);

    if (count($uriParts) > 1) {
        $controllerName = ucfirst($uriParts[0]) . 'Controller';
        $method = $uriParts[1];
    } else {
        $controllerName = ucfirst($uriParts[0]) . 'Controller';
        $method = 'index';
    }

    handleControllerMethod($controllerName, $method);
}

function handleControllerMethod($controllerName, $method)
{
    $controllerPath = CONTROLLERS_PATH . $controllerName . '.php';

    if (file_exists($controllerPath)) {
        require_once $controllerPath;
        $controller = new $controllerName();

        if (method_exists($controller, $method)) {
            $controller->{$method}();
        } else {
            send404Response("Metódus nem található.");
        }
    } else {
        send404Response("Controller nem található.");
    }
}

function send404Response($message)
{
    header("Location: /");
}
