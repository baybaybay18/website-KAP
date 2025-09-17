<?php
require_once 'config.php';

// Hancurkan semua data sesi
$_SESSION = array();

if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

session_destroy();

// Arahkan kembali ke halaman login
header("location: admin_login.php");
exit();
?>
