<?php
require_once '../../includes/auth.php';
require_once '../../includes/db.php';
require_once '../../includes/utils.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    send_response(false, ['error' => 'Method not allowed'], 405);
}

$data = json_decode(file_get_contents('php://input'), true);

if (empty($data['admin_id']) || empty($data['password'])) {
    send_response(false, ['error' => 'Please provide admin_id and password.'], 400);
}

try {
    $stmt = $pdo->prepare("SELECT id, password_hash FROM admins WHERE admin_id = ?");
    $stmt->execute([$data['admin_id']]);
    $admin = $stmt->fetch();

    if ($admin && password_verify($data['password'], $admin['password_hash'])) {
        session_unset();
        session_destroy();
        session_start();

        $_SESSION['admin_id'] = $admin['id'];
        $_SESSION['role'] = 'admin';

        log_audit('admin_login', null, 'admin', $admin['id']);
        send_response(true, ['message' => 'Authority login successful.']);
    } else {
        send_response(false, ['error' => 'Invalid admin ID or password.'], 401);
    }
} catch (PDOException $e) {
    send_response(false, ['error' => 'An unexpected error occurred.'], 500);
}
?>