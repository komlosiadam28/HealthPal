<?php
class LogoutHandler {
    public function processLogout(): void {
        session_unset(); 
        session_destroy();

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