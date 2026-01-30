<?php
require_once '../../includes/auth.php';

header('Content-Type: application/json');

session_unset();
session_destroy();

echo json_encode(['success' => true]);
?>