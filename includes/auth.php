<?php
ini_set('session.cookie_httponly', 1);
// ini_set('session.cookie_secure', 1); // Only for HTTPS
session_start();

// CORS Headers
$origin = $_SERVER['HTTP_ORIGIN'] ?? 'http://localhost:5173';
header("Access-Control-Allow-Origin: $origin");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS, PUT, DELETE");
header("Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With");
header("Access-Control-Allow-Credentials: true");

if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
    exit;
}

function is_api_request()
{
    return strpos($_SERVER['REQUEST_URI'], '/api') === 0;
}

function generate_csrf_token()
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verify_csrf_token($token)
{
    if (!isset($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $token)) {
        return false;
    }
    return true;
}

function require_user()
{
    if (!isset($_SESSION['user_id'])) {
        if (is_api_request()) {
            http_response_code(401);
            echo json_encode(['success' => false, 'error' => 'Authentication required']);
            exit;
        }
        header("Location: /user/login");
        exit;
    }
}

function require_admin()
{
    if (!isset($_SESSION['admin_id'])) {
        if (is_api_request()) {
            http_response_code(403);
            echo json_encode(['success' => false, 'error' => 'Access denied']);
            exit;
        }
        header("Location: /admin/login");
        exit;
    }
}

function require_evacuator()
{
    if (!isset($_SESSION['evacuator_id'])) {
        if (is_api_request()) {
            http_response_code(403);
            echo json_encode(['success' => false, 'error' => 'Access denied']);
            exit;
        }
        header("Location: /evacuator/login");
        exit;
    }
}
?>