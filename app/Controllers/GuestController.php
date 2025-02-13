<?php
class GuestController {
    public function index() {
        $page = "index";
        $title = "Főoldal";
        require_once ROOT_PATH . "../app/views/layouts/guest.php";
    }

    public function regisztracio() {
        $page = "registration";
        $title = "Regisztráció";
        require_once ROOT_PATH . "../app/views/layouts/guest.php";
    }

    public function bejelentkezes() {
        $page = "index";
        $title = "Bejelentkezés";
        require_once ROOT_PATH . "../app/views/layouts/guest.php";
    }

    public function funkciok() {
        $page = "index";
        $page = "Funkciók";
        require_once ROOT_PATH . "../app/views/layouts/guest.php";
    }

    public function rolunk() {
        $page = "index";
        $title = "Rólunk";
        require_once ROOT_PATH . "../app/views/layouts/guest.php";
    }

    public function kapcsolat() {
        $page = "index";
        $title = "Kapcsolat";
        require_once ROOT_PATH . "../app/views/layouts/guest.php";
    }
}
