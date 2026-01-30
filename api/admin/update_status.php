<?php
header('Content-Type: application/json');
require_once '../../includes/db.php';
require_once '../../includes/auth.php';

if (!isset($_SESSION['admin_id'])) {
    echo json_encode(['success' => false, 'error' => 'Unauthorized']);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);

if (!$data || !isset($data['id']) || !isset($data['status'])) {
    echo json_encode(['success' => false, 'error' => 'Missing required fields']);
    exit;
}

$id = $data['id'];
$status = $data['status'];

if (!in_array($status, ['pending', 'in_progress', 'resolved'])) {
    echo json_encode(['success' => false, 'error' => 'Invalid status']);
    exit;
}

try {
    $stmt = $pdo->prepare("UPDATE emergencies SET status = ?, updated_at = CURRENT_TIMESTAMP WHERE id = ?");
    $stmt->execute([$status, $id]);
    
    // If resolved, free up the evacuator
    if ($status === 'resolved') {
        $stmt = $pdo->prepare("SELECT evacuator_id FROM emergencies WHERE id = ?");
        $stmt->execute([$id]);
        $evac_id = $stmt->fetchColumn();
        
        if ($evac_id) {
            $pdo->prepare("UPDATE evacuators SET status = 'available' WHERE id = ?")->execute([$evac_id]);
        }
    }
    
    echo json_encode(['success' => true]);
} catch (Exception $e) {
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}
?>