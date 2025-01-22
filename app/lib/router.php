<?php
if(!$_SESSION["logged_in"]) {
    require_once(CONTROLLERS_PATH . "GuestController.php");
    $controller = new GuestController();
    if($_SERVER['REQUEST_URI'] == "/") {
        $controller->index();
    } else {
        $uri = trim($_SERVER['REQUEST_URI'], '/');

        if (method_exists($controller, $uri)) {
            $controller->{$uri}();
        } else {
            http_response_code(404);
            echo "404 - Az oldal nem található.";
        }
    }
} else {
    $uri = trim($_SERVER['REQUEST_URI'], '/');

    if (!empty($uri)) {
        $uriParts = explode('/', $uri);
        
        if (count($uriParts) > 1) {
            $controllerName = ucfirst($uriParts[0]) . 'Controller';
            $method = $uriParts[1];

            if (file_exists(CONTROLLERS_PATH . $controllerName . '.php')) {
                require_once(CONTROLLERS_PATH . $controllerName . '.php');
                $controller = new $controllerName();

                if (method_exists($controller, $method)) {
                    $controller->{$method}();
                } else {
                    http_response_code(404);
                    echo "404 - Az oldal nem található (metódus).";
                }
            } else {
                http_response_code(404);
                echo "404 - Az oldal nem található (controller).";
            }
        } else {
            $controllerName = ucfirst($uriParts[0]) . 'Controller';

            if (file_exists(CONTROLLERS_PATH . $controllerName . '.php')) {
                require_once(CONTROLLERS_PATH . $controllerName . '.php');
                $controller = new $controllerName();

                if (method_exists($controller, 'index')) {
                    $controller->index();
                } else {
                    http_response_code(404);
                    echo "404 - Az oldal nem található (index metódus).";
                }
            } else {
                http_response_code(404);
                echo "404 - Az oldal nem található (controller).";
            }
        }
    } else {
        http_response_code(404);
        echo "404 - Az oldal nem található.";
    }
}

?>