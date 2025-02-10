<?php
class GuestController {
    public function index() {
        require_once(ROOT_PATH . "../app/views/pages/guest/index.php");
    }

    public function regisztracio() {
        require_once(ROOT_PATH . "../app/views/pages/guest/registartion.php");
    }

    public function bejelentkezes() {
        require_once(ROOT_PATH . "../app/views/index.php");
    }

    public function funkciok() {
        require_once(ROOT_PATH . "../app/views/index.php");
    }

    public function rolunk() {
        require_once(ROOT_PATH . "../app/views/index.php");
    }

    public function kapcsolat() {
        require_once(ROOT_PATH . "../app/views/index.php");
    }
}

?>