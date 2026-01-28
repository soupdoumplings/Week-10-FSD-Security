<?php

// Prevent JavaScript access to session cookies
$cookieParams = [
    'lifetime' => 0, // Session cookie
    'path' => '/',
    'domain' => '', // Current domain
    'secure' => isset($_SERVER['HTTPS']),
    'httponly' => true, // Creating HttpOnly cookie
    'samesite' => 'Lax' // Reduce CSRF risk
];

session_set_cookie_params($cookieParams);

// Start the session
session_start();

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
?>
