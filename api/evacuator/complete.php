<?php
require_once '../../includes/auth.php';
require_once '../../includes/db.php';
require_once '../../includes/utils.php';

header('Content-Type: application/json');

// Check authentication
require_evacuator();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    send_response(false, ['error' => 'Method not allowed'], 405);
}

$data = json_decode(file_get_contents('php://input'), true);
$evacuator_id = $_SESSION['evacuator_id'];

if (empty($data['id'])) {
    send_response(false, ['error' => 'Please provide emergency id.'], 400);
}

try {
    $pdo->beginTransaction();

    // Verify task belongs to this evacuator and is in progress
    $stmt = $pdo->prepare("SELECT id FROM emergencies WHERE id = ? AND evacuator_id = ? AND status = 'in_progress' FOR UPDATE");
    $stmt->execute([$data['id'], $evacuator_id]);
    if (!$stmt->fetch()) {
        $pdo->rollBack();
        send_response(false, ['error' => 'Task not found or already completed.'], 404);
    }

    // Update emergency
    $stmt = $pdo->prepare("UPDATE emergencies SET status = 'resolved', updated_at = CURRENT_TIMESTAMP WHERE id = ?");
    $stmt->execute([$data['id']]);

    // Update evacuator
    $stmt = $pdo->prepare("UPDATE evacuators SET status = 'available' WHERE id = ?");
    $stmt->execute([$evacuator_id]);

    log_audit('task_completed', "Emergency ID: {$data['id']}", 'evacuator', $evacuator_id);

    $pdo->commit();
    send_response(true, ['message' => 'Task marked as completed. Team is now available.']);
} catch (PDOException $e) {
    if ($pdo->inTransaction())
        $pdo->rollBack();
    send_response(false, ['error' => 'An unexpected error occurred.'], 500);
}
?>