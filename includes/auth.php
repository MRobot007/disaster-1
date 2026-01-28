<?php
ini_set('session.cookie_httponly', 1);
// ini_set('session.cookie_secure', 1); // Only for HTTPS
session_start();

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
?>
