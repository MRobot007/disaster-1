<?php
header('Content-Type: application/json');
require_once '../../includes/db.php';
require_once '../../includes/auth.php';

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'error' => 'Unauthorized']);
    exit;
}

try {
    $user_id = $_SESSION['user_id'];

    // STRICTOR ACCESS: Return only the most recent status, even for the old emergencies endpoint
    $stmt = $pdo->prepare("SELECT status FROM emergencies WHERE user_id = ? ORDER BY timestamp DESC LIMIT 1");
    $stmt->execute([$user_id]);
    $latest = $stmt->fetch();

    // We return an array to maintain compatibility but strip all data
    $data = [];
    if ($latest) {
        $data = [['status' => $latest['status']]];
    }

    echo json_encode(['success' => true, 'data' => $data]);
} catch (Exception $e) {
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}
?>