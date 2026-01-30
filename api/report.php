<?php
header('Content-Type: application/json');
require_once '../includes/config.php';
require_once '../includes/db.php';
require_once '../includes/auth.php';
require_once '../includes/utils.php';

check_rate_limit('report');
$idempotency_hash = handle_idempotency();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'error' => 'Method not allowed']);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true);

if (!$input) {
    echo json_encode(['success' => false, 'error' => 'Invalid input']);
    exit;
}

// Note: We removed the check for user_id to allow guest reporting as per requirement
// But we still track if they are logged in for priority/user mapping
$user_id = $_SESSION['user_id'] ?? null;
$voice_text = $input['voice_text'] ?? '';
$selected_chips = $input['selected_chips'] ?? [];
$lat = $input['lat'] ?? null;
$lng = $input['lng'] ?? null;
$people = $input['people'] ?? 1;
$image_data = $input['image'] ?? null;
$image_path = null;

if ($image_data) {
    $img = str_replace('data:image/png;base64,', '', $image_data);
    $img = str_replace('data:image/jpeg;base64,', '', $img);
    $img = str_replace(' ', '+', $img);
    $data = base64_decode($img);
    $filename = 'emergency_' . time() . '_' . uniqid() . '.jpg';
    $filepath = '../uploads/' . $filename;
    if (file_put_contents($filepath, $data)) {
        $image_path = '/uploads/' . $filename;
    }
}

// Severity Logic
$severity = $input['severity'] ?? 'low'; // Use provided severity or default to low

// If severity is not provided or not valid, calculate it
$valid_severities = ['low', 'medium', 'high', 'critical'];
if (!in_array($severity, $valid_severities)) {
    $severity = 'low';
    $all_keywords = array_merge($selected_chips, explode(' ', strtolower($voice_text)));
    
    $high_keywords = ['medical', 'trapped'];
    $critical_keywords = ['fire'];
    $low_keywords = ['food', 'water'];
    
    foreach ($all_keywords as $keyword) {
        $keyword = trim(strtolower($keyword));
        if (in_array($keyword, $critical_keywords)) {
            $severity = 'critical';
            break; 
        }
        if (in_array($keyword, $high_keywords)) {
            $severity = 'high';
        }
        if ($severity === 'low' && (in_array($keyword, $low_keywords))) {
            $severity = 'low';
        }
    }
}

$help_type = !empty($selected_chips) ? implode(', ', $selected_chips) : substr($voice_text, 0, 100);

if (empty($help_type)) {
    $help_type = "Emergency";
}

try {
    $stmt = $pdo->prepare("INSERT INTO emergencies (user_id, help_type, voice_text, lat, lng, severity, people, image_path, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'pending')");
    $stmt->execute([$user_id, $help_type, $voice_text, $lat, $lng, $severity, $people, $image_path]);
    $report_id = $pdo->lastInsertId();

    log_audit('report_submitted', "Report ID: $report_id, Severity: $severity", $user_id);

    $response = [
        'success' => true,
        'message' => 'Emergency report submitted successfully.',
        'id' => $report_id
    ];

    save_idempotency($idempotency_hash, $response);
    echo json_encode($response);
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'error' => 'Database error: ' . $e->getMessage()]);
}
?>
