<?php
class GuestController {

    public function indexPage($route) {
        require_once("../core/views/pages/guest/" . $route['page'] . "." . $route['pageExtension']);
    }

    public function registrationPage($route) {
        require_once("../core/views/layouts/guest.php");
    }

    public function registration($route) {
        require_once(LIB_PATH . "auth/registration.php");
    }
}


?>
