<?php
class VernyomasnaploController {
    public function index() {
        $page = "vernyomas";
        $title = "Vérnyomásnapló";
        require_once LAYOUTS_PATH . "authed.php";
    }

    public function vernyomasRogzites() {
        require_once LIB_PATH . "vernyomasRogzites.php";
    }

    public function getVernyomasAdatok() {
        require_once LIB_PATH . "getVernyomasAdatok.php";
    }

    public function deleteVernyomasAdat() {
        require_once LIB_PATH . "deleteVernyomasAdat.php";
    }

    public function vernyomasModositas() {
        require_once LIB_PATH . "editVernyomas.php";
    }
}
