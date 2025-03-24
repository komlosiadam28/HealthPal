<?php
class ProfilController {
    public function index() {
        $page = "profile";
        $title = "Profil";
        require_once LAYOUTS_PATH . "authed.php";
    }

    public function getProfilAdatok() {
        require_once LIB_PATH . "getIndexDatas.php";
    }
}
