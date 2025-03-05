<?php
class HomeController {
    public function index() {
        $page = "home";
        $title = "Főoldal";
        require_once LAYOUTS_PATH . "home.php";
    }
}
