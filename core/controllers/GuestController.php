<?php
class GuestController {

    public function index() {
        require_once(ROOT_PATH . "core/views/pages/guest/index.html");
    }

    public function registration() {
        require_once(ROOT_PATH . "core/views/pages/auth/registration.html");
    }
}

?>
