<?php
require_once '../../includes/auth.php';

header('Content-Type: application/json');

if (isset($_SESSION['role'])) {
    echo json_encode([
        'success' => true,
        'role' => $_SESSION['role'],
        'user_id' => $_SESSION['user_id'] ?? $_SESSION['admin_id'] ?? $_SESSION['evacuator_id'] ?? null
    ]);
} else {
    echo json_encode(['success' => false, 'error' => 'Not authenticated']);
}
?>