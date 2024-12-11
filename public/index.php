<?php
/*
    Health Pal
    (c) 2024 Komlósi Ádám, Csuhaj Zsolt János, Schlégl Kriszián
*/
define("INIT_AUTH", 1);
require_once("init.php");
require_once(ROOT_PATH . "core/lib/Router.php");
require_once(ROOT_PATH . "core/controllers/GuestController.php");
$guestController = new GuestController();
if(CONFIG["site_allowed"]) {
    $router = new Router();
    $router->addRoute('GET', '/', [$guestController, 'index']);
    $router->addRoute('GET', '/regisztracio', [$guestController, 'registration']);
    $router->dispatch();
} else {
    $router = new Router();
    $router->addRoute('GET', '/', 'core/views/pages/landing/landing.html');
    $router->dispatch();
}

?>