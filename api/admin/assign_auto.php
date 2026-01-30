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

try {
    $pdo->beginTransaction();

    // 1. Fetch pending emergencies sorted by severity (priority) and timestamp
    $stmt = $pdo->prepare("SELECT id, severity, priority FROM emergencies WHERE status = 'pending' ORDER BY priority ASC, timestamp ASC FOR UPDATE");
    $stmt->execute();
    $emergencies = $stmt->fetchAll();

    if (!$emergencies) {
        $pdo->rollBack();
        send_response(true, ['message' => 'No pending emergencies to assign.']);
    }

    $assignments = [];

    foreach ($emergencies as $emergency) {
        // Find best available evacuator:
        // HIGH -> high
        // MEDIUM -> medium -> high
        // LOW -> low -> medium -> high

        $required_capability = $emergency['severity']; // 'high', 'medium', 'low'

        $capability_order = [];
        if ($required_capability === 'high') {
            $capability_order = ["'high'"];
        } elseif ($required_capability === 'medium') {
            $capability_order = ["'medium'", "'high'"];
        } else {
            $capability_order = ["'low'", "'medium'", "'high'"];
        }

        $order_clause = implode(',', $capability_order);

        // Find the first available evacuator in the capability chain
        $sql = "SELECT id, team_name FROM evacuators WHERE status = 'available' AND capability_level IN ($order_clause) ORDER BY CASE capability_level ";
        foreach ($capability_order as $idx => $cap) {
            $sql .= "WHEN $cap THEN $idx ";
        }
        $sql .= "END ASC LIMIT 1 FOR UPDATE";

        $stmt = $pdo->query($sql);
        $evacuator = $stmt->fetch();

        if ($evacuator) {
            // Assign
            $stmt = $pdo->prepare("UPDATE emergencies SET evacuator_id = ?, status = 'in_progress', assigned_at = CURRENT_TIMESTAMP WHERE id = ?");
            $stmt->execute([$evacuator['id'], $emergency['id']]);

            $stmt = $pdo->prepare("UPDATE evacuators SET status = 'busy' WHERE id = ?");
            $stmt->execute([$evacuator['id']]);

            $assignments[] = [
                'emergency_id' => $emergency['id'],
                'team_name' => $evacuator['team_name']
            ];
        }
    }

    if ($assignments) {
        log_audit('auto_assignment_run', "Assignments made: " . count($assignments), 'admin', $_SESSION['admin_id']);
    }

    $pdo->commit();
    send_response(true, ['message' => 'Auto-assignment complete.', 'assignments' => $assignments]);
} catch (PDOException $e) {
    if ($pdo->inTransaction())
        $pdo->rollBack();
    send_response(false, ['error' => 'An unexpected error occurred: ' . $e->getMessage()], 500);
}
?>