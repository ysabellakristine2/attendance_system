<?php
require_once 'core/database.php';

    // Clear all session data
    $_SESSION = [];
    // Unset all session variables
    unset($_SESSION['username']);
    unset($_SESSION['user_id']);
    unset($_SESSION['message']);

    // Destroy the session
    session_destroy();

    // Delete the session cookie so PHP can’t reload it
    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000,
            $params["path"], $params["domain"],
            $params["secure"], $params["httponly"]
        );
    }
    // Redirect to login page
    header('Location: index.php');
    exit();  // Ensure the script stops executing after the redirect

