<?php
require_once '../../includes/auth.php';
require_once '../../includes/db.php';
require_once '../../includes/utils.php';

header('Content-Type: application/json');

// Check authentication
require_user();

$user_id = $_SESSION['user_id'];

try {
    $stmt = $pdo->prepare("SELECT status FROM emergencies WHERE user_id = ? ORDER BY created_at DESC LIMIT 1");
    $stmt->execute([$user_id]);
    $result = $stmt->fetch();

    if ($result) {
        send_response(true, ['status' => $result['status']]);
    } else {
        send_response(false, ['error' => 'No emergency reports found.'], 404);
    }
} catch (PDOException $e) {
    send_response(false, ['error' => 'An unexpected error occurred.'], 500);
}
?>