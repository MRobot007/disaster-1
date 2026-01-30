<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/db.php';

function log_audit($action, $details = null, $user_id = null) {
    global $pdo;
    $user_id = $user_id ?: ($_SESSION['user_id'] ?? $_SESSION['admin_id'] ?? $_SESSION['evacuator_id'] ?? null);
    $ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
    
    $stmt = $pdo->prepare("INSERT INTO audit_log (user_id, action, details, ip_address) VALUES (?, ?, ?, ?)");
    $stmt->execute([$user_id, $action, $details, $ip]);
}

function check_rate_limit($endpoint) {
    global $pdo;
    $ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
    $now = time();
    
    $stmt = $pdo->prepare("SELECT * FROM rate_limits WHERE ip_address = ? AND endpoint = ?");
    $stmt->execute([$ip, $endpoint]);
    $limit = $stmt->fetch();
    
    if ($limit) {
        $last_request = strtotime($limit['last_request']);
        if (($now - $last_request) < RATE_LIMIT_WINDOW) {
            if ($limit['request_count'] >= RATE_LIMIT_MAX_REQUESTS) {
                http_response_code(429);
                echo json_encode(['error' => 'Too many requests']);
                exit;
            }
            $stmt = $pdo->prepare("UPDATE rate_limits SET request_count = request_count + 1, last_request = CURRENT_TIMESTAMP WHERE ip_address = ? AND endpoint = ?");
            $stmt->execute([$ip, $endpoint]);
        } else {
            $stmt = $pdo->prepare("UPDATE rate_limits SET request_count = 1, last_request = CURRENT_TIMESTAMP WHERE ip_address = ? AND endpoint = ?");
            $stmt->execute([$ip, $endpoint]);
        }
    } else {
        $stmt = $pdo->prepare("INSERT INTO rate_limits (ip_address, endpoint, request_count) VALUES (?, ?, 1)");
        $stmt->execute([$ip, $endpoint]);
    }
}

function handle_idempotency() {
    global $pdo;
    $key = $_SERVER['HTTP_IDEMPOTENCY_KEY'] ?? null;
    if (!$key) return null;
    
    $hash = hash('sha256', $key);
    $stmt = $pdo->prepare("SELECT response_body FROM idempotency_keys WHERE key_hash = ?");
    $stmt->execute([$hash]);
    $cached = $stmt->fetch();
    
    if ($cached) {
        header('X-Cache: HIT');
        echo $cached['response_body'];
        exit;
    }
    return $hash;
}

function save_idempotency($hash, $response) {
    global $pdo;
    if (!$hash) return;
    $stmt = $pdo->prepare("INSERT INTO idempotency_keys (key_hash, response_body) VALUES (?, ?)");
    $stmt->execute([$hash, json_encode($response)]);
}

function generate_csrf_token() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verify_csrf_token($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}
?>