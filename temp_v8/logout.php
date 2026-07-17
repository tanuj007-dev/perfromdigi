<?php
declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) {
    @session_start();
}

$_SESSION = [];
@session_destroy();
setcookie('pdm_logged_in', '', time() - 3600, "/");

header('Location: /requirements.php');
exit;
