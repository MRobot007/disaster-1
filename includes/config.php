<?php
// Phase Toggles
define('PHASE_2', true);
define('PHASE_3', false);

// Security Settings
define('SESSION_LIFETIME', 3600);
define('RATE_LIMIT_WINDOW', 60); // seconds
define('RATE_LIMIT_MAX_REQUESTS', 30);

// DB Configuration
define('DB_TYPE', 'sqlite'); // 'sqlite' or 'mysql'
define('DB_HOST', 'localhost');
define('DB_NAME', 'disaster_db');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_PATH', __DIR__ . '/../data/rescueroute.db');

// Idempotency
define('IDEMPOTENCY_RETENTION', 86400); // 24 hours

// Retention Policy
define('AUDIT_RETENTION_DAYS', 30);
?>