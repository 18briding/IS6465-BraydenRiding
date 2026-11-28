<?php
// Include before output on every protected page.
function startAppSession() {
    if (session_status() !== PHP_SESSION_ACTIVE) {
        $isSecure = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
        session_set_cookie_params(['lifetime' => 0, 'path' => '/', 'secure' => $isSecure, 'httponly' => true, 'samesite' => 'Lax']);
        session_start();
    }
}

function requireLogin() {
    startAppSession();
    if (empty($_SESSION['user_id']) || empty($_SESSION['role'])) {
        header('Location: login.php');
        exit;
    }
}

function logoutUser() {
    startAppSession();
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
    }
    session_destroy();
}
?>
