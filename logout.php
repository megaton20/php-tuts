<?php
require_once 'config/auth.php';

// 1. Empty the session array
$_SESSION = [];

// 2. Expire the session cookie in the browser
if (ini_get('session.use_cookies')) {
    $params = session_get_cookie_params();
    setcookie(
        session_name(),
        '',
        time() - 42000,
        $params['path'],
        $params['domain'],
        $params['secure'],
        $params['httponly']
    );
}

// 3. Destroy the session data on the server
session_destroy();

// 4. Back to login
header('Location: login.php');
exit;