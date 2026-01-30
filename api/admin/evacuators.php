<?php
header('Content-Type: application/json');
require_once '../../includes/db.php';
require_once '../../includes/auth.php';

if (!isset($_SESSION['admin_id'])) {
    echo json_encode(['success' => false, 'error' => 'Unauthorized']);
    exit;
}

try {
    $stmt = $pdo->query("SELECT id, team_name, capability_level, status FROM evacuators ORDER BY team_name ASC");
    $evacuators = $stmt->fetchAll();
    echo json_encode(['success' => true, 'data' => $evacuators]);
} catch (Exception $e) {
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}
?>