<?php
header('Content-Type: application/json');
require_once '../../includes/db.php';
require_once '../../includes/auth.php';

if (!isset($_SESSION['admin_id'])) {
    echo json_encode(['success' => false, 'error' => 'Unauthorized']);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);

if (!$data || !isset($data['emergency_id']) || !isset($data['evacuator_id'])) {
    echo json_encode(['success' => false, 'error' => 'Missing required fields']);
    exit;
}

$emergency_id = $data['emergency_id'];
$evacuator_id = $data['evacuator_id'];

try {
    $pdo->beginTransaction();

    // Check if evacuator is available
    $stmt = $pdo->prepare("SELECT status FROM evacuators WHERE id = ?");
    $stmt->execute([$evacuator_id]);
    $evac_status = $stmt->fetchColumn();

    if ($evac_status !== 'available') {
        throw new Exception('Evacuator team is currently busy');
    }

    // Update emergency
    $stmt = $pdo->prepare("UPDATE emergencies SET evacuator_id = ?, status = 'in_progress', assigned_at = CURRENT_TIMESTAMP WHERE id = ?");
    $stmt->execute([$evacuator_id, $emergency_id]);

    // Update evacuator
    $stmt = $pdo->prepare("UPDATE evacuators SET status = 'busy' WHERE id = ?");
    $stmt->execute([$evacuator_id]);

    $pdo->commit();
    echo json_encode(['success' => true]);
} catch (Exception $e) {
    if ($pdo->inTransaction()) $pdo->rollBack();
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}
?>