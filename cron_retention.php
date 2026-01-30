<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/db.php';

echo "Running data retention policy...\n";

try {
    // 1. Clean up old audit logs
    $stmt = $pdo->prepare("DELETE FROM audit_log WHERE created_at < date('now', ?)");
    $stmt->execute(['-' . AUDIT_RETENTION_DAYS . ' days']);
    $count = $stmt->rowCount();
    echo "Deleted $count old audit logs.\n";

    // 2. Clean up old idempotency keys
    $stmt = $pdo->prepare("DELETE FROM idempotency_keys WHERE created_at < date('now', '-1 day')");
    $stmt->execute();
    $count = $stmt->rowCount();
    echo "Deleted $count expired idempotency keys.\n";

    echo "Retention policy complete!\n";
} catch (Exception $e) {
    echo "Error running retention policy: " . $e->getMessage() . "\n";
}
?>