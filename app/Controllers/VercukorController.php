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

    public function getVercukorAdatok() {
        require_once LIB_PATH . "getVercukorAdatok.php";
    }
    
    public function torles() {
        require_once LIB_PATH . "deleteVercukorAdat.php";
    } 

    public function vercukorModositas() {
        require_once LIB_PATH . "editVercukor.php";
    }
}
