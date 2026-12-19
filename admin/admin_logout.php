<?php
//start the session with safe cookie 
if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'httponly' => true,
        'secure' => !empty($_SERVER['HTTPS']),
        'samesite' => 'Lax',
]);
session_start();
}

//clearing the session data
$_SESSION = [];

// deleting the session cookie in the browser
if (ini_get('session.use_cookies')) {
    $p = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000, $p['path'],
    $p['domain'], $p['secure'], $p['httponly']);
}

//destroying  the session
session_destroy();

//redirecting to the login page
header('Location: admin_login.php');
exit;

