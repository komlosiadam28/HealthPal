<?php
if (!defined("INIT_AUTH")) {
    http_response_code(403);
    die("Nincs hozzáférésed ehhez az oldalhoz.");
}

try {
    define("ROOT_PATH", __DIR__ . DIRECTORY_SEPARATOR);
    define("CONFIG", parse_ini_file(ROOT_PATH . "../app/config/app.ini"));
    define("CONTROLLERS_PATH", __DIR__ . DIRECTORY_SEPARATOR . "../app/Controllers/");
    define("MODEL_PATH", __DIR__ . DIRECTORY_SEPARATOR . "../app/Models/");
    define("LAYOUTS_PATH", __DIR__ . DIRECTORY_SEPARATOR . "../app/views/layouts/");
    define("INCLUDES_PATH", __DIR__ . DIRECTORY_SEPARATOR . "../app/views/includes/");
    define("PAGES_PATH", __DIR__ . DIRECTORY_SEPARATOR . "../app/views/pages/");
    define("LIB_PATH", ROOT_PATH.CONFIG["lib_path"].DIRECTORY_SEPARATOR);
    define('DB_PREFIX', CONFIG['db_prefix']);

    if(!CONFIG["production"]) {
        error_reporting(E_ALL);
        ini_set("display_errors", 1);
    } else {
        error_reporting(0);
        ini_set("display_errors", 0);
    }

    session_start();
    if (!isset($_SESSION['logged_in'])) {
        $_SESSION['logged_in'] = false;
    }

    if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity'] > 1800)) { 
        session_unset(); 
        session_destroy();
    }
    $_SESSION['last_activity'] = time();
} catch (\Exception $e) {
    die("Az oldal betöltése sikertelen.\nHiba:".$e->getMessage());
}
