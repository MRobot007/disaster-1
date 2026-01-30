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

if (empty($data['emergency_id']) || empty($data['evacuator_id'])) {
    send_response(false, ['error' => 'Please provide emergency_id and evacuator_id.'], 400);
}

try {
    $pdo->beginTransaction();

    // Verify evacuator is available
    $stmt = $pdo->prepare("SELECT status FROM evacuators WHERE id = ? FOR UPDATE");
    $stmt->execute([$data['evacuator_id']]);
    $evac = $stmt->fetch();

    if (!$evac || $evac['status'] !== 'available') {
        $pdo->rollBack();
        send_response(false, ['error' => 'Evacuator is not available.'], 409);
    }

    // Update emergency
    $stmt = $pdo->prepare("UPDATE emergencies SET evacuator_id = ?, status = 'in_progress', assigned_at = CURRENT_TIMESTAMP WHERE id = ?");
    $stmt->execute([$data['evacuator_id'], $data['emergency_id']]);

    // Update evacuator
    $stmt = $pdo->prepare("UPDATE evacuators SET status = 'busy' WHERE id = ?");
    $stmt->execute([$data['evacuator_id']]);

    log_audit('manual_assignment', "Emergency: {$data['emergency_id']}, Team: {$data['evacuator_id']}", 'admin', $_SESSION['admin_id']);

    $pdo->commit();
    send_response(true, ['message' => 'Team assigned successfully.']);
} catch (PDOException $e) {
    if ($pdo->inTransaction())
        $pdo->rollBack();
    send_response(false, ['error' => 'An unexpected error occurred.'], 500);
}
?>