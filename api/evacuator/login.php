<?php
require_once '../../includes/auth.php';
require_once '../../includes/db.php';
require_once '../../includes/utils.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    send_response(false, ['error' => 'Method not allowed'], 405);
}

$data = json_decode(file_get_contents('php://input'), true);

if (empty($data['team_name']) || empty($data['password'])) {
    send_response(false, ['error' => 'Please provide team_name and password.'], 400);
}

try {
    $stmt = $pdo->prepare("SELECT id, password_hash FROM evacuators WHERE team_name = ?");
    $stmt->execute([$data['team_name']]);
    $evac = $stmt->fetch();

    if ($evac && password_verify($data['password'], $evac['password_hash'])) {
        session_unset();
        session_destroy();
        session_start();

        $_SESSION['evacuator_id'] = $evac['id'];
        $_SESSION['role'] = 'evacuator';

        log_audit('evacuator_login', null, 'evacuator', $evac['id']);
        send_response(true, ['message' => 'Team login successful.']);
    } else {
        send_response(false, ['error' => 'Invalid team name or password.'], 401);
    }
} catch (PDOException $e) {
    send_response(false, ['error' => 'An unexpected error occurred.'], 500);
}
?>