<?php
$conn = new mysqli("localhost", "root", "", "atlantis_iv");
if ($conn->connect_error) {
    die("DB Connection Failed");
}
session_start();

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

function verify_csrf() {
    if (
        empty($_SERVER['HTTP_X_CSRF_TOKEN']) ||
        $_SERVER['HTTP_X_CSRF_TOKEN'] !== $_SESSION['csrf_token']
    ) {
        http_response_code(403);
        exit('CSRF validation failed');
    }
}
