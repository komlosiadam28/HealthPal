<?php
class CiklusnaploController {
    public function index() {
        $page = "ciklusnaplo";
        $title = "Ciklusnapló";
        require_once LAYOUTS_PATH . "authed.php";
    }

    public function addCycle() {
        require_once LIB_PATH . "addCycle.php";
    }
}
