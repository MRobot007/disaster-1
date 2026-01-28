<?php
header('Content-Type: application/json');
require_once '../includes/db.php';
require_once '../includes/auth.php';

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'error' => 'Unauthorized']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'error' => 'Method not allowed']);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true);

if (!$input) {
    echo json_encode(['success' => false, 'error' => 'Invalid input']);
    exit;
}

$user_id = $_SESSION['user_id'];
$voice_text = $input['voice_text'] ?? '';
$selected_chips = $input['selected_chips'] ?? [];
$lat = $input['lat'] ?? null;
$lng = $input['lng'] ?? null;
$photo_base64 = $input['photo_base64'] ?? null;
$timestamp = $input['timestamp'] ?? date('c');

$help_type = !empty($selected_chips) ? implode(', ', $selected_chips) : substr($voice_text, 0, 100);

if (empty($help_type)) {
    $help_type = "Emergency";
}

$photo_url = null;
if ($photo_base64) {
    $upload_dir = __DIR__ . '/../uploads/';
    $filename = 'emergency_' . time() . '_' . uniqid() . '.jpg';
    $data = explode(',', $photo_base64);
    if (count($data) > 1) {
        file_put_contents($upload_dir . $filename, base64_decode($data[1]));
        $photo_url = '/uploads/' . $filename;
    }
}

try {
    $stmt = $pdo->prepare("INSERT INTO emergencies (user_id, help_type, voice_text, lat, lng, timestamp, status, photo_url) VALUES (?, ?, ?, ?, ?, ?, 'pending', ?)");
    $stmt->execute([$user_id, $help_type, $voice_text, $lat, $lng, $timestamp, $photo_url]);

    echo json_encode([
        'success' => true,
        'message' => 'Your emergency request has been sent.',
        'id' => $pdo->lastInsertId()
    ]);
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'error' => 'Database error: ' . $e->getMessage()]);
}
?>
