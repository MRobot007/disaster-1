<?php
header('Content-Type: application/json');
require_once '../../includes/db.php';
require_once '../../includes/auth.php';

if (!isset($_SESSION['admin_id'])) {
    echo json_encode(['success' => false, 'error' => 'Unauthorized']);
    exit;
}

try {
    // Sorting order: Status (pending first), Severity (high/critical first), Timestamp (newest first)
    // In SQL, we can use CASE for status and severity to control order
    $sql = "SELECT e.*, ev.team_name as evacuator_team 
            FROM emergencies e 
            LEFT JOIN evacuators ev ON e.evacuator_id = ev.id 
            ORDER BY 
                CASE e.status 
                    WHEN 'pending' THEN 1 
                    WHEN 'in_progress' THEN 2 
                    WHEN 'resolved' THEN 3 
                END,
                CASE e.severity 
                    WHEN 'critical' THEN 1 
                    WHEN 'high' THEN 2 
                    WHEN 'medium' THEN 3 
                    WHEN 'low' THEN 4 
                END,
                e.timestamp DESC";
    
    $stmt = $pdo->query($sql);
    $emergencies = $stmt->fetchAll();
    
    echo json_encode(['success' => true, 'data' => $emergencies]);
} catch (Exception $e) {
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}
?>