<?php
class LogoutHandler {
    public function processLogout(): void {

        $_SESSION['logged_in'] = false;
        $_SESSION['user_id'] = "";
        $_SESSION['user_name'] = "";
        $_SESSION['user_email'] = "";

        $this->showLogoutSuccess();
    }

    private function showLogoutSuccess(): void {
        echo "<script type='text/javascript'>
            window.location.href = '/';
            </script>";
        exit();
    }
}

$logoutHandler = new LogoutHandler();
$logoutHandler->processLogout();