<?php
if (!defined("INIT_AUTH")) {
    http_response_code(403);
    die("Nincs hozzáférésed ehhez az oldalhoz.");
}

try {
    error_reporting(E_ALL);
    ini_set("display_errors", 1);

    define("ROOT_PATH", __DIR__ . DIRECTORY_SEPARATOR);
    define("CONFIG", parse_ini_file(ROOT_PATH . "../app/config/app.ini")); # konfigurációs fájl
    define("CONTROLLERS_PATH", __DIR__ . DIRECTORY_SEPARATOR . "../app/Controllers/");
    define("LIB_PATH", ROOT_PATH.CONFIG["lib_path"].DIRECTORY_SEPARATOR);

    session_start();
    if (!isset($_SESSION['logged_in'])) {
        $_SESSION['logged_in'] = false;
    }
} catch (\Exception $e) {
    die("Az oldal betöltése sikertelen.\nHiba:".$e->getMessage());
}
