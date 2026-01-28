<?php
require_once '../includes/db.php';
require_once '../includes/auth.php';
require_admin();

// Base query for sorting
// 1. status (pending first)
// 2. severity (high first - though we default medium for now)
// 3. timestamp (newest first)
$sql = "SELECT e.*, u.name as user_name, u.email as user_email 
        FROM emergencies e 
        LEFT JOIN users u ON e.user_id = u.id 
        ORDER BY 
            CASE WHEN e.status = 'pending' THEN 0 
                 WHEN e.status = 'in_progress' THEN 1 
                 ELSE 2 END, 
            CASE WHEN e.severity = 'high' THEN 0 
                 WHEN e.severity = 'medium' THEN 1 
                 ELSE 2 END, 
            e.timestamp DESC";

try {
    $stmt = $pdo->query($sql);
    $emergencies = $stmt->fetchAll();
} catch (PDOException $e) {
    $emergencies = [];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - RescueRoute AI</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/css/style.css">
    <script src="https://unpkg.com/lucide@latest"></script>
</head>
<body>
    <div class="container" style="max-width: 600px;">
        <div class="admin-header">
            <div style="display: flex; justify-content: space-between; align-items: center;">
                <h1>Dispatch Dashboard</h1>
                <a href="/logout.php" style="font-size: 11px; color: #888;">Logout</a>
            </div>
            <p style="font-size: 13px; color: #666;">Logged in as: <?php echo htmlspecialchars($_SESSION['admin_name']); ?></p>
        </div>

        <div class="emergency-list" id="emergencyList">
            <?php if (empty($emergencies)): ?>
                <p style="text-align: center; color: #999; padding: 40px;">No emergency reports found.</p>
            <?php else: ?>
                <?php foreach ($emergencies as $report): ?>
                    <div class="emergency-item" data-id="<?php echo $report['id']; ?>">
                        <div class="item-header">
                            <div>
                                <span class="item-badge badge-<?php echo $report['severity']; ?>">
                                    <?php echo $report['severity']; ?>
                                </span>
                                <span style="font-size: 14px; font-weight: 700; margin-left: 8px;">
                                    <?php echo htmlspecialchars($report['help_type']); ?>
                                </span>
                            </div>
                            <span class="status-badge status-<?php echo $report['status']; ?>">
                                <?php echo str_replace('_', ' ', $report['status']); ?>
                            </span>
                        </div>

                        <div style="display: flex; gap: 12px; align-items: flex-start;">
                            <?php if ($report['photo_url']): ?>
                                <a href="<?php echo htmlspecialchars($report['photo_url']); ?>" target="_blank">
                                    <img src="<?php echo htmlspecialchars($report['photo_url']); ?>" style="width: 80px; height: 80px; object-fit: cover; border-radius: 8px; border: 1px solid #ddd;">
                                </a>
                            <?php endif; ?>
                            <p style="font-size: 13px; color: #333; margin: 0; flex: 1;">
                                <?php echo htmlspecialchars($report['voice_text'] ?: 'No voice description provided.'); ?>
                            </p>
                        </div>

                        <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 12px; font-size: 11px; color: #888;">
                            <span>Reported by: <?php echo htmlspecialchars($report['user_name']); ?></span>
                            <span><?php echo date('M d, H:i', strtotime($report['timestamp'])); ?></span>
                        </div>

                        <div style="display: flex; gap: 12px; margin-top: 8px;">
                            <a href="https://www.google.com/maps?q=<?php echo $report['lat']; ?>,<?php echo $report['lng']; ?>" target="_blank" style="color: #1c7ed6; text-decoration: none; font-size: 11px; display: flex; align-items: center; gap: 4px;">
                                <i data-lucide="map-pin" size="12"></i> View on Map
                            </a>
                        </div>

                        <div class="admin-controls">
                            <select onchange="updateStatus(<?php echo $report['id']; ?>, this.value)">
                                <option value="pending" <?php echo $report['status'] == 'pending' ? 'selected' : ''; ?>>Pending</option>
                                <option value="in_progress" <?php echo $report['status'] == 'in_progress' ? 'selected' : ''; ?>>In Progress</option>
                                <option value="resolved" <?php echo $report['status'] == 'resolved' ? 'selected' : ''; ?>>Resolved</option>
                            </select>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

    <script>
        lucide.createIcons();

        async function updateStatus(id, status) {
            try {
                const response = await fetch('/api/admin/update_status.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ id, status })
                });
                const res = await response.json();
                if (!res.success) alert(res.error || 'Update failed');
                else location.reload(); // Refresh to re-sort
            } catch (err) {
                alert('Update failed');
            }
        }
        
        // Simple auto-refresh
        setTimeout(() => location.reload(), 15000);
    </script>
</body>
</html>
