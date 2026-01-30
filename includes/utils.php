<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/db.php';

function log_audit($action, $details = null, $role = null, $user_id = null)
{
    global $pdo;
    $user_id = $user_id ?: ($_SESSION['user_id'] ?? $_SESSION['admin_id'] ?? $_SESSION['evacuator_id'] ?? null);
    $role = $role ?: ($_SESSION['role'] ?? 'guest');
    $ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';

    $stmt = $pdo->prepare("INSERT INTO audit_log (user_id, role, action, details, ip_address) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$user_id, $role, $action, $details, $ip]);
}

function send_response($success, $data = [], $http_code = 200)
{
    http_response_code($http_code);
    header('Content-Type: application/json');
    echo json_encode(array_merge(['success' => $success], $data));
    exit;
}
?>