<?php
ini_set('session.cookie_httponly', 1);
// ini_set('session.cookie_secure', 1); // Only for HTTPS
session_start();

// CORS Headers - Use a more flexible origin for development
$origin = $_SERVER['HTTP_ORIGIN'] ?? 'http://localhost:5173';
header("Access-Control-Allow-Origin: $origin");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS, PUT, DELETE");
header("Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With");
header("Access-Control-Allow-Credentials: true");

if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
    exit;
}

function generate_csrf_token() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verify_csrf_token($token) {
    if (!isset($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $token)) {
        return false;
    }
    return true;
}

function require_user() {
    if (!isset($_SESSION['user_id'])) {
        header("Location: /user/login.php");
        exit;
    }
}

function require_admin() {
    if (!isset($_SESSION['admin_id'])) {
        header("Location: /admin/login.php");
        exit;
    }
}

function require_evacuator() {
    if (!isset($_SESSION['evacuator_id'])) {
        header("Location: /evacuator/login.php");
        exit;
    }
}

function redirect_if_logged_in() {
    if (isset($_SESSION['user_id'])) {
        header("Location: /user/report.php");
        exit;
    }
}

function redirect_if_admin_logged_in() {
    if (isset($_SESSION['admin_id'])) {
        header("Location: /admin/index.php");
        exit;
    }
}

function redirect_if_evacuator_logged_in() {
    if (isset($_SESSION['evacuator_id'])) {
        header("Location: /evacuator/index.php");
        exit;
    }
}
?>
