<?php
require_once __DIR__ . '/config/db.php';

// Unset all session variables
$_SESSION = [];

// Delete the session cookie if present
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(
        session_name(),
        '',
        time() - 42000,
        $params["path"],
        $params["domain"],
        $params["secure"],
        $params["httponly"]
    );
}

// Destroy session
session_destroy();

// Start a fresh session to deliver sign-out notification
session_start();
setFlash('info', 'You have been signed out safely. Thank you for visiting Vitora Holdings.');
header('Location: login.php');
exit;
