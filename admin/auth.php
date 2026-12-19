<?php

//start a session with safe cookie
if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'httponly' => true,
        'secure' => !empty($_SERVER['HTTPS']),
        'samesite' => 'Lax',
    ]);
    session_start();
}
//controll cache
header('Cache-Control: no-store, no-cache, must-revalidate');
header('Pragma: no-cache');
header('Expires: 0');

// the admin id
if (!isset($_SESSION['admin_id'])) {
    header('Location: admin_login.php');
    exit;
}
