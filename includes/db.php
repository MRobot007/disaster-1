<?php
require_once __DIR__ . '/config.php';

try {
    if (DB_TYPE === 'mysql') {
        $dsn = "mysql:host=" . DB_HOST . ";charset=utf8mb4";
        $pdo = new PDO($dsn, DB_USER, DB_PASS);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        
        // Create database if not exists
        $pdo->exec("CREATE DATABASE IF NOT EXISTS " . DB_NAME);
        $pdo->exec("USE " . DB_NAME);
    } else {
        $pdo = new PDO("sqlite:" . DB_PATH);
    }

    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    $pdo->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);

    $is_mysql = (DB_TYPE === 'mysql');
    $pk_auto = $is_mysql ? "INT AUTO_INCREMENT PRIMARY KEY" : "INTEGER PRIMARY KEY AUTOINCREMENT";
    $text_type = $is_mysql ? "VARCHAR(255)" : "TEXT";
    $longtext_type = $is_mysql ? "TEXT" : "TEXT";
    $datetime_def = $is_mysql ? "DATETIME DEFAULT CURRENT_TIMESTAMP" : "DATETIME DEFAULT CURRENT_TIMESTAMP";

    // Users table
    $pdo->exec("CREATE TABLE IF NOT EXISTS users (
        id $pk_auto,
        name $text_type NOT NULL,
        email VARCHAR(191) UNIQUE NOT NULL,
        password_hash $text_type NOT NULL,
        created_at $datetime_def
    ) " . ($is_mysql ? "ENGINE=InnoDB DEFAULT CHARSET=utf8mb4" : ""));

    // Admins table
    $pdo->exec("CREATE TABLE IF NOT EXISTS admins (
        id $pk_auto,
        username VARCHAR(191) UNIQUE NOT NULL,
        password_hash $text_type NOT NULL,
        created_at $datetime_def
    ) " . ($is_mysql ? "ENGINE=InnoDB DEFAULT CHARSET=utf8mb4" : ""));

    // Evacuators table
    $pdo->exec("CREATE TABLE IF NOT EXISTS evacuators (
        id $pk_auto,
        team_name VARCHAR(191) UNIQUE NOT NULL,
        password_hash $text_type NOT NULL,
        capability_level $text_type,
        status $text_type DEFAULT 'available',
        created_at $datetime_def
    ) " . ($is_mysql ? "ENGINE=InnoDB DEFAULT CHARSET=utf8mb4" : ""));

    // Emergencies table
    $pdo->exec("CREATE TABLE IF NOT EXISTS emergencies (
        id $pk_auto,
        user_id INT NOT NULL,
        help_type $text_type,
        severity $text_type DEFAULT 'medium',
        people INT DEFAULT 1,
        voice_text $longtext_type,
        lat DOUBLE,
        lng DOUBLE,
        status $text_type DEFAULT 'pending',
        evacuator_id INT,
        assigned_at DATETIME,
        image_path $text_type,
        timestamp $datetime_def,
        created_at $datetime_def,
        updated_at $datetime_def,
        INDEX (user_id),
        INDEX (evacuator_id)
    ) " . ($is_mysql ? "ENGINE=InnoDB DEFAULT CHARSET=utf8mb4" : ""));

    // Audit Log table
    $pdo->exec("CREATE TABLE IF NOT EXISTS audit_log (
        id $pk_auto,
        user_id INT,
        action $text_type NOT NULL,
        details $longtext_type,
        ip_address VARCHAR(45),
        created_at $datetime_def
    ) " . ($is_mysql ? "ENGINE=InnoDB DEFAULT CHARSET=utf8mb4" : ""));

    // Idempotency Keys table
    $pdo->exec("CREATE TABLE IF NOT EXISTS idempotency_keys (
        key_hash VARCHAR(64) PRIMARY KEY,
        response_body $longtext_type,
        created_at $datetime_def
    ) " . ($is_mysql ? "ENGINE=InnoDB DEFAULT CHARSET=utf8mb4" : ""));

    // Rate Limiting table
    $pdo->exec("CREATE TABLE IF NOT EXISTS rate_limits (
        ip_address VARCHAR(45),
        endpoint VARCHAR(100),
        request_count INT DEFAULT 1,
        last_request $datetime_def,
        PRIMARY KEY (ip_address, endpoint)
    ) " . ($is_mysql ? "ENGINE=InnoDB DEFAULT CHARSET=utf8mb4" : ""));

    // Seed default admin
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM admins WHERE username = ?");
    $stmt->execute(['admin01']);
    if ($stmt->fetchColumn() == 0) {
        $pdo->prepare("INSERT INTO admins (username, password_hash) VALUES (?, ?)")
            ->execute(['admin01', password_hash('admin123', PASSWORD_DEFAULT)]);
    }

    // Seed default evacuators
    $evacuators = [
        ['Team Alpha', 'high'],
        ['Team Beta', 'medium'],
        ['Team Gamma', 'low']
    ];
    foreach ($evacuators as $evac) {
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM evacuators WHERE team_name = ?");
        $stmt->execute([$evac[0]]);
        if ($stmt->fetchColumn() == 0) {
            $pdo->prepare("INSERT INTO evacuators (team_name, password_hash, capability_level) VALUES (?, ?, ?)")
                ->execute([$evac[0], password_hash('team123', PASSWORD_DEFAULT), $evac[1]]);
        }
    }

} catch (\PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}
?>
