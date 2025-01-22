<?php
/*
    Inicializálja az alap beállításokat, majd betölti a rendszermagot.
*/



if (!defined("INIT_AUTH")) {
    http_response_code(403);
    die("Nincs hozzáférésed ehhez az oldalhoz.");
}

try {
    /* Hibajelentés */
    error_reporting(E_ALL);
    ini_set("display_errors", 1);

    /* Elérési útvonalak */
    define("ROOT_PATH", __DIR__ . DIRECTORY_SEPARATOR);
    define("CONFIG", parse_ini_file(ROOT_PATH . "../app/config/app.ini")); # konfigurációs fájl
    define("CONTROLLERS_PATH", __DIR__ . DIRECTORY_SEPARATOR . "../app/Controllers/");
    define("LIB_PATH", ROOT_PATH.CONFIG["lib_path"].DIRECTORY_SEPARATOR);

    /* Session */
    session_start();
    if (!isset($_SESSION['logged_in'])) {
        $_SESSION['logged_in'] = false;
    }
} catch (\Exception $e) {
    die("Az oldal betöltése sikertelen.\nHiba:".$e->getMessage());
}

?>