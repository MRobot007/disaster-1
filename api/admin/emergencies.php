<?php
require_once '../../includes/auth.php';
require_once '../../includes/db.php';
require_once '../../includes/utils.php';

header('Content-Type: application/json');

// Check authentication
require_admin();

try {
    // Sorted by: 1. severity (high -> low), 2. timestamp (oldest first)
    // In our schema, priority 1=high, 2=medium, 3=low, so ASC works.
    $stmt = $pdo->prepare("
        SELECT e.*, ev.team_name as assigned_team 
        FROM emergencies e 
        LEFT JOIN evacuators ev ON e.evacuator_id = ev.id
        ORDER BY e.priority ASC, e.timestamp ASC
    ");
    $stmt->execute();
    $emergencies = $stmt->fetchAll();

    send_response(true, ['data' => $emergencies]);
} catch (PDOException $e) {
    send_response(false, ['error' => 'An unexpected error occurred.'], 500);
}
?>