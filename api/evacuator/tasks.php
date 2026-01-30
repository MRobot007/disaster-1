<?php
header('Content-Type: application/json');
require_once '../../includes/db.php';
require_once '../../includes/auth.php';

if (!isset($_SESSION['evacuator_id'])) {
    echo json_encode(['success' => false, 'error' => 'Unauthorized']);
    exit;
}

$evac_id = $_SESSION['evacuator_id'];

try {
    // Fetch only 'in_progress' tasks for this team
    $stmt = $pdo->prepare("SELECT * FROM emergencies WHERE evacuator_id = ? AND status = 'in_progress' ORDER BY timestamp DESC");
    $stmt->execute([$evac_id]);
    $tasks = $stmt->fetchAll();
    
    echo json_encode(['success' => true, 'data' => $tasks]);
} catch (Exception $e) {
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}
?>