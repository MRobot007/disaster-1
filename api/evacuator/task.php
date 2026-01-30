<?php
require_once '../../includes/auth.php';
require_once '../../includes/db.php';
require_once '../../includes/utils.php';

header('Content-Type: application/json');

// Check authentication
require_evacuator();

$evacuator_id = $_SESSION['evacuator_id'];

try {
    $stmt = $pdo->prepare("
        SELECT id, help_type, severity, voice_text, lat, lng, status, assigned_at 
        FROM emergencies 
        WHERE evacuator_id = ? AND status = 'in_progress' 
        LIMIT 1
    ");
    $stmt->execute([$evacuator_id]);
    $task = $stmt->fetch();

    if ($task) {
        send_response(true, ['task' => $task]);
    } else {
        send_response(false, ['error' => 'No active tasks found.'], 404);
    }
} catch (PDOException $e) {
    send_response(false, ['error' => 'An unexpected error occurred.'], 500);
}
?>