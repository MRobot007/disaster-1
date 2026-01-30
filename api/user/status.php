<?php
header('Content-Type: application/json');
require_once '../../includes/db.php';
require_once '../../includes/auth.php';

if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['success' => false, 'error' => 'Unauthorized']);
    exit;
}

$user_id = $_SESSION['user_id'];

try {
    // Return ONLY the status of the MOST RECENT request
    $stmt = $pdo->prepare("SELECT status FROM emergencies WHERE user_id = ? ORDER BY timestamp DESC LIMIT 1");
    $stmt->execute([$user_id]);
    $emergency = $stmt->fetch();
    
    if ($emergency) {
        echo json_encode([
            'success' => true, 
            'status' => $emergency['status']
        ]);
    } else {
        echo json_encode([
            'success' => true, 
            'status' => 'none'
        ]);
    }
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'error' => 'Server error']);
}
?>