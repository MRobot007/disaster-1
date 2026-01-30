<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../includes/db.php';

$response = [
    'status' => 'healthy',
    'timestamp' => date('c'),
    'database' => 'disconnected',
    'phase_2' => PHASE_2,
    'phase_3' => PHASE_3
];

try {
    $pdo->query("SELECT 1");
    $response['database'] = 'connected';
} catch (Exception $e) {
    $response['status'] = 'unhealthy';
    $response['error'] = $e->getMessage();
}

echo json_encode($response);
?>