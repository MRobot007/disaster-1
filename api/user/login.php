<?php
require_once '../../includes/auth.php';
require_once '../../includes/db.php';
require_once '../../includes/utils.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    send_response(false, ['error' => 'Method not allowed'], 405);
}

$data = json_decode(file_get_contents('php://input'), true);

if (empty($data['email']) || empty($data['password'])) {
    send_response(false, ['error' => 'Please provide email and password.'], 400);
}

try {
    $stmt = $pdo->prepare("SELECT id, password_hash FROM users WHERE email = ?");
    $stmt->execute([$data['email']]);
    $user = $stmt->fetch();

    if ($user && password_verify($data['password'], $user['password_hash'])) {
        // Clear old session
        session_unset();
        session_destroy();
        session_start();

        $_SESSION['user_id'] = $user['id'];
        $_SESSION['role'] = 'user';

        log_audit('user_login', null, 'user', $user['id']);
        send_response(true, ['message' => 'Login successful.']);
    } else {
        send_response(false, ['error' => 'Invalid email or password.'], 401);
    }
} catch (PDOException $e) {
    send_response(false, ['error' => 'An unexpected error occurred.'], 500);
}
?>