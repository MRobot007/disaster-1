<?php
require_once __DIR__ . '/config.php';

try {
    if (DB_TYPE === 'mysql') {
        $dsn = "mysql:host=" . DB_HOST . ";charset=utf8mb4";
        $pdo = new PDO($dsn, DB_USER, DB_PASS);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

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

    // 1. Users table (Citizen)
    $pdo->exec("CREATE TABLE IF NOT EXISTS users (
        id $pk_auto,
        name $text_type NOT NULL,
        email VARCHAR(191) UNIQUE NOT NULL,
        password_hash $text_type NOT NULL,
        created_at $datetime_def
    ) " . ($is_mysql ? "ENGINE=InnoDB DEFAULT CHARSET=utf8mb4" : ""));

    // 2. Admins table (Authority)
    $pdo->exec("CREATE TABLE IF NOT EXISTS admins (
        id $pk_auto,
        admin_id VARCHAR(191) UNIQUE NOT NULL,
        password_hash $text_type NOT NULL,
        created_at $datetime_def
    ) " . ($is_mysql ? "ENGINE=InnoDB DEFAULT CHARSET=utf8mb4" : ""));

    // 3. Evacuators table (Response Team)
    $pdo->exec("CREATE TABLE IF NOT EXISTS evacuators (
        id $pk_auto,
        team_name VARCHAR(191) UNIQUE NOT NULL,
        password_hash $text_type NOT NULL,
        capability_level $text_type NOT NULL, -- high, medium, low
        status $text_type DEFAULT 'available', -- available, busy
        created_at $datetime_def
    ) " . ($is_mysql ? "ENGINE=InnoDB DEFAULT CHARSET=utf8mb4" : ""));

    // 4. Emergencies table
    $pdo->exec("CREATE TABLE IF NOT EXISTS emergencies (
        id $pk_auto,
        user_id INT NOT NULL,
        help_type $text_type,
        severity $text_type NOT NULL, -- high, medium, low
        priority INT NOT NULL, -- 1=high, 2=medium, 3=low (for sorting)
        people INT DEFAULT 1,
        voice_text $longtext_type,
        lat DOUBLE,
        lng DOUBLE,
        timestamp $datetime_def,
        status $text_type DEFAULT 'pending', -- pending, in_progress, resolved
        evacuator_id INT,
        assigned_at DATETIME,
        created_at $datetime_def,
        updated_at $datetime_def,
        FOREIGN KEY (user_id) REFERENCES users(id),
        FOREIGN KEY (evacuator_id) REFERENCES evacuators(id)
    ) " . ($is_mysql ? "ENGINE=InnoDB DEFAULT CHARSET=utf8mb4" : ""));

    // 5. Audit Log (Security)
    $pdo->exec("CREATE TABLE IF NOT EXISTS audit_log (
        id $pk_auto,
        user_id INT, -- can be user_id, admin_id or evacuator_id ref
        role $text_type, 
        action $text_type NOT NULL,
        details $longtext_type,
        ip_address VARCHAR(45),
        created_at $datetime_def
    ) " . ($is_mysql ? "ENGINE=InnoDB DEFAULT CHARSET=utf8mb4" : ""));

    // Indices for performance
    if ($is_mysql) {
        $pdo->exec("CREATE INDEX IF NOT EXISTS idx_emergency_status ON emergencies(status)");
        $pdo->exec("CREATE INDEX IF NOT EXISTS idx_emergency_severity ON emergencies(severity)");
        $pdo->exec("CREATE INDEX IF NOT EXISTS idx_evacuator_status ON evacuators(status)");
    }

    // Seed default admin if none exists
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM admins WHERE admin_id = ?");
    $stmt->execute(['admin01']);
    if ($stmt->fetchColumn() == 0) {
        $pdo->prepare("INSERT INTO admins (admin_id, password_hash) VALUES (?, ?)")
            ->execute(['admin01', password_hash('admin123', PASSWORD_DEFAULT)]);
    }

} catch (\PDOException $e) {
    die("Database migration failed: " . $e->getMessage());
}
?>