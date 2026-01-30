<?php
require_once '../../includes/auth.php'; // Includes session_start and CORS
require_once '../../includes/db.php';

header('Content-Type: application/json');

// Read JSON input
$data = json_decode(file_get_contents('php://input'), true);

if (!$data || !isset($data['email']) || !isset($data['password']) || !isset($data['role'])) {
    http_response_code(400);
    echo json_encode(['success' => false, 'error' => 'Please provide all required login details.']);
    exit;
}

$email = $data['email'];
$password = $data['password'];
$role = $data['role'];

try {
    $user = null;
    if ($role === 'user') {
        $stmt = $pdo->prepare("SELECT id, password_hash FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password_hash'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['role'] = 'user';
        } else {
            $user = null; // Mark as failed
        }
    } elseif ($role === 'admin') {
        $stmt = $pdo->prepare("SELECT id, password_hash FROM admins WHERE username = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password_hash'])) {
            $_SESSION['admin_id'] = $user['id'];
            $_SESSION['role'] = 'admin';
        } else {
            $user = null;
        }
    } elseif ($role === 'evacuator') {
        $stmt = $pdo->prepare("SELECT id, password_hash FROM evacuators WHERE team_name = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password_hash'])) {
            $_SESSION['evacuator_id'] = $user['id'];
            $_SESSION['role'] = 'evacuator';
        } else {
            $user = null;
        }
    }

    if ($user) {
        echo json_encode(['success' => true]);
    } else {
        http_response_code(401);
        echo json_encode(['success' => false, 'error' => 'Invalid credentials. Please check your details and try again.']);
    }
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'error' => 'An unexpected error occurred. Please try again later.']);
}
?>