<?php
class VercukorController {
    public function index() {
        $page = "vercukor";
        $title = "Vércukor";
        require_once LAYOUTS_PATH . "authed.php";
    }

    public function vercukorHozzaadas() {
        require_once LIB_PATH . "addBloodSugarMeasurement.php";
    }
}
