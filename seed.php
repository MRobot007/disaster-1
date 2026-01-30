<?php
require_once __DIR__ . '/includes/db.php';

echo "Seeding database...\n";

try {
    // Add sample users
    $users = [
        ['John Doe', 'john@example.com', 'password123'],
        ['Jane Smith', 'jane@example.com', 'password123']
    ];

    foreach ($users as $user) {
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM users WHERE email = ?");
        $stmt->execute([$user[1]]);
        if ($stmt->fetchColumn() == 0) {
            $pdo->prepare("INSERT INTO users (name, email, password_hash) VALUES (?, ?, ?)")
                ->execute([$user[0], $user[1], password_hash($user[2], PASSWORD_DEFAULT)]);
            echo "Added user: {$user[0]}\n";
        }
    }

    // Add some sample emergencies
    $stmt = $pdo->prepare("SELECT id FROM users LIMIT 1");
    $stmt->execute();
    $user_id = $stmt->fetchColumn();

    if ($user_id) {
        $stmt = $pdo->prepare("INSERT INTO emergencies (user_id, help_type, severity, people, status, lat, lng) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$user_id, 'Medical', 'high', 2, 'pending', 40.7128, -74.0060]);
        $stmt->execute([$user_id, 'Flood', 'medium', 1, 'pending', 40.7130, -74.0070]);
        echo "Added sample emergencies\n";
    }

    echo "Seeding complete!\n";
} catch (Exception $e) {
    echo "Error seeding database: " . $e->getMessage() . "\n";
}
?>