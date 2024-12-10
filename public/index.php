<?php
/*
    Health Pal
    (c) 2024 Komlósi Ádám, Csuhaj Zsolt János, Schlégl Kriszián
*/
define("INIT_AUTH", 1);
require_once("init.php");
if(CONFIG["site_allowed"]) {
    require_once(ROOT_PATH . "core/lib/Router.php");
    $router = new Router();
    $router->addRoute('GET', '/', 'core/views/pages/guest/index.html');
    $router->addRoute('GET', '/regisztracio', 'core/views/pages/auth/registration.html');
    $router->dispatch();
} else {
    $router = new Router();
    $router->addRoute('GET', '/', 'core/views/pages/landing/landing.html');
    $router->dispatch();
}

?>