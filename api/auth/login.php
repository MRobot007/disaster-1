<?php
header('Content-Type: application/json');
require_once '../../includes/db.php';
require_once '../../includes/auth.php';

$data = json_decode(file_get_contents('php://input'), true);

if (!$data || !isset($data['email']) || !isset($data['password']) || !isset($data['role'])) {
    echo json_encode(['success' => false, 'error' => 'Missing required fields']);
    exit;
}

$email = $data['email'];
$password = $data['password'];
$role = $data['role'];

try {
    if ($role === 'user') {
        $stmt = $pdo->prepare("SELECT id, password_hash FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password_hash'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['role'] = 'user';
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['success' => false, 'error' => 'Invalid email or password']);
        }
    } elseif ($role === 'admin') {
        $stmt = $pdo->prepare("SELECT id, password_hash FROM admins WHERE username = ?");
        $stmt->execute([$email]); // 'email' field used for 'username' in admin login
        $admin = $stmt->fetch();

        if ($admin && password_verify($password, $admin['password_hash'])) {
            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['role'] = 'admin';
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['success' => false, 'error' => 'Invalid username or password']);
        }
    } elseif ($role === 'evacuator') {
        $stmt = $pdo->prepare("SELECT id, password_hash FROM evacuators WHERE team_name = ?");
        $stmt->execute([$email]); // 'email' field used for 'team_name' in evacuator login
        $evac = $stmt->fetch();

        if ($evac && password_verify($password, $evac['password_hash'])) {
            $_SESSION['evacuator_id'] = $evac['id'];
            $_SESSION['role'] = 'evacuator';
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['success' => false, 'error' => 'Invalid team name or password']);
        }
    } else {
        echo json_encode(['success' => false, 'error' => 'Invalid role']);
    }
} catch (Exception $e) {
    echo json_encode(['success' => false, 'error' => 'Server error: ' . $e->getMessage()]);
}
?>