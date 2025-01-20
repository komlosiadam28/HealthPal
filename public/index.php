<?php
/*
    Health Pal
    (c) 2024 Csuhaj Zsolt, Schlégl Krisztián, Komlósi Ádám
*/
define("INIT_AUTH", 1);
require_once("init.php");
require_once(ROOT_PATH . "core/lib/Router.php");
if(CONFIG["site_allowed"]) {
    require_once(ROOT_PATH . "core/lib/guestRoutes.php");
} else {
    $router = new Router();
    $router->addRoute('GET', '/', 'core/views/layouts/landing.php', 'core/views/layouts/landing', '.php', 'Nem elérhető', 'Az oldal jelenleg nem elérhető!', '', '');
    $router->dispatch();
}

?>