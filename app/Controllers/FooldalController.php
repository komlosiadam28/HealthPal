<?php
class FooldalController {
    public function index() {
        $page = "home";
        $title = "Főoldal";
        require_once LAYOUTS_PATH . "authed.php";
    }
}
