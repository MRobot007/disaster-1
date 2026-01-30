<?php
require_once '../../includes/auth.php';
require_once '../../includes/db.php';
require_once '../../includes/utils.php';

header('Content-Type: application/json');

// Check authentication
require_admin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    send_response(false, ['error' => 'Method not allowed'], 405);
}

$data = json_decode(file_get_contents('php://input'), true);

if (empty($data['id']) || empty($data['status'])) {
    send_response(false, ['error' => 'Please provide emergency id and status.'], 400);
}

$valid_statuses = ['pending', 'in_progress', 'resolved'];
if (!in_array($data['status'], $valid_statuses)) {
    send_response(false, ['error' => 'Invalid status.'], 400);
}

try {
    $stmt = $pdo->prepare("UPDATE emergencies SET status = ?, updated_at = CURRENT_TIMESTAMP WHERE id = ?");
    $stmt->execute([$data['status'], $data['id']]);

    log_audit('status_update', "ID: {$data['id']}, Status: {$data['status']}", 'admin', $_SESSION['admin_id']);
    send_response(true, ['message' => 'Status updated successfully.']);
} catch (PDOException $e) {
    send_response(false, ['error' => 'An unexpected error occurred.'], 500);
}
?>