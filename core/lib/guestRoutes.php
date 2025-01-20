<?php
require_once LIB_PATH . '/controllers/GuestController.php';

$router = new Router();
$router->addRoute('GET', '/', [new GuestController(), 'indexPage'], 'index', 'html', '', '', '', '');
$router->addRoute('GET', '/regisztracio', [new GuestController(), 'registrationPage'], 'registration', 'html', 'Regisztráció', 'Regisztráció', 'Regisztrálj a HealthPal platformra, ahol nyomon követheted egészségedet és fitnesz céljaidat.', 'regisztráció, egészség, fitnesz, HealthPal, egészségügyi mentor, egészséges életmód');
$router->addRoute('POST', '/registration', [new GuestController(), 'registration']);
$router->dispatch();
?>