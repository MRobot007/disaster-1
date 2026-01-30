<?php
require_once '../../includes/auth.php';
require_once '../../includes/db.php';
require_once '../../includes/utils.php';

header('Content-Type: application/json');

// Check authentication
require_user();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    send_response(false, ['error' => 'Method not allowed'], 405);
}

$data = json_decode(file_get_contents('php://input'), true);
$user_id = $_SESSION['user_id'];

try {
    // Constraint: Submit ONE emergency request at a time
    $stmt = $pdo->prepare("SELECT id FROM emergencies WHERE user_id = ? AND status IN ('pending', 'in_progress')");
    $stmt->execute([$user_id]);
    if ($stmt->fetch()) {
        send_response(false, ['error' => 'You already have an active emergency request.'], 409);
    }

    $voice_text = $data['voice_text'] ?? '';
    $selected_chips = $data['selected_chips'] ?? [];
    $lat = $data['lat'] ?? null;
    $lng = $data['lng'] ?? null;
    $people = $data['people'] ?? 1;

    // Severity mapping (BACKEND ONLY)
    // HIGH: Medical, Trapped, Fire
    // MEDIUM: Flood
    // LOW: Food, Water

    $severity = 'low';
    $priority = 3; // 1=high, 2=medium, 3=low

    $high_chips = ['Medical', 'Trapped', 'Fire'];
    $medium_chips = ['Flood'];

    foreach ($selected_chips as $chip) {
        if (in_array($chip, $high_chips)) {
            $severity = 'high';
            $priority = 1;
            break;
        }
        if (in_array($chip, $medium_chips)) {
            $severity = 'medium';
            $priority = 2;
        }
    }

    $help_type = !empty($selected_chips) ? implode(', ', $selected_chips) : 'Emergency';

    $stmt = $pdo->prepare("INSERT INTO emergencies (user_id, help_type, severity, priority, people, voice_text, lat, lng, timestamp) VALUES (?, ?, ?, ?, ?, ?, ?, ?, CURRENT_TIMESTAMP)");
    $stmt->execute([$user_id, $help_type, $severity, $priority, $people, $voice_text, $lat, $lng]);

    $report_id = $pdo->lastInsertId();
    log_audit('emergency_reported', "ID: $report_id, Severity: $severity", 'user', $user_id);

    send_response(true, ['message' => 'Report submitted successfully.', 'id' => $report_id]);
} catch (PDOException $e) {
    send_response(false, ['error' => 'An unexpected error occurred.'], 500);
}
?>