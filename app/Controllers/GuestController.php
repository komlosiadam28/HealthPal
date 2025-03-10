<?php
class GuestController {
    public function index() {
        $page = "index";
        $title = "Főoldal";
        require_once LAYOUTS_PATH . "guest.php";
    }

    public function regisztracio() {
        $page = "registration";
        $title = "Regisztráció";
        require_once LAYOUTS_PATH . "guest.php";
    }

    public function regisztralas() {
        require_once LIB_PATH . "register.php";
    }

    public function bejelentkezes() {
        $page = "login";
        $title = "Bejelentkezés";
        require_once LAYOUTS_PATH . "guest.php";
    }

    public function bejelentkez() {
        require_once LIB_PATH . "login.php";
    }

    public function funkciok() {
        $page = "index";
        $page = "Funkciók";
        require_once LAYOUTS_PATH . "guest.php";
    }

    public function rolunk() {
        $page = "aboutUs";
        $title = "Rólunk";
        require_once LAYOUTS_PATH . "guest.php";
    }

    public function kapcsolat() {
        $page = "contact";
        $title = "Kapcsolat";
        require_once LAYOUTS_PATH . "guest.php";
    }
    public function partnerek() {
        $page = "partners";
        $title = "Partnereink";
        require_once LAYOUTS_PATH . "guest.php";
    }
    public function gyik() {
        $page = "gyik";
        $title = "Gyakori Kérdések";
        require_once LAYOUTS_PATH . "guest.php";
    }
}
