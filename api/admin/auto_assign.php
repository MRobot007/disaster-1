<?php
header('Content-Type: application/json');
require_once '../../includes/db.php';
require_once '../../includes/auth.php';

if (!isset($_SESSION['admin_id'])) {
    echo json_encode(['success' => false, 'error' => 'Unauthorized']);
    exit;
}

try {
    $pdo->beginTransaction();

    // 1. Get all pending emergencies sorted by severity (high first) and timestamp
    $stmt = $pdo->query("SELECT * FROM emergencies WHERE status = 'pending' ORDER BY 
                        CASE severity WHEN 'critical' THEN 1 WHEN 'high' THEN 2 WHEN 'medium' THEN 3 WHEN 'low' THEN 4 END, 
                        timestamp ASC");
    $pending = $stmt->fetchAll();

    // 2. Get all available evacuators
    $stmt = $pdo->query("SELECT * FROM evacuators WHERE status = 'available'");
    $available_evacs = $stmt->fetchAll();

    $assigned_count = 0;

    foreach ($pending as $emergency) {
        if (empty($available_evacs)) break;

        $best_evac_index = -1;
        
        // Capability mapping: high (3), medium (2), low (1)
        $cap_map = ['high' => 3, 'medium' => 2, 'low' => 1];
        $sev_map = ['critical' => 3, 'high' => 3, 'medium' => 2, 'low' => 1];

        $required_cap = $sev_map[$emergency['severity']] ?? 1;

        // Find the lowest capability evacuator that can handle this severity
        foreach ($available_evacs as $index => $evac) {
            $evac_cap = $cap_map[$evac['capability_level']] ?? 1;
            
            if ($evac_cap >= $required_cap) {
                if ($best_evac_index === -1 || $evac_cap < $cap_map[$available_evacs[$best_evac_index]['capability_level']]) {
                    $best_evac_index = $index;
                }
            }
        }

        if ($best_evac_index !== -1) {
            $evac = $available_evacs[$best_evac_index];
            
            // Assign
            $pdo->prepare("UPDATE emergencies SET evacuator_id = ?, status = 'in_progress', assigned_at = CURRENT_TIMESTAMP WHERE id = ?")
                ->execute([$evac['id'], $emergency['id']]);
            
            $pdo->prepare("UPDATE evacuators SET status = 'busy' WHERE id = ?")
                ->execute([$evac['id']]);

            // Remove from available list for this loop
            array_splice($available_evacs, $best_evac_index, 1);
            $assigned_count++;
        }
    }

    $pdo->commit();
    echo json_encode(['success' => true, 'assigned_count' => $assigned_count]);
} catch (Exception $e) {
    if ($pdo->inTransaction()) $pdo->rollBack();
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}
?>