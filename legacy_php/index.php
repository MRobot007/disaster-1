<?php
require_once 'includes/auth.php';

// Auto-redirect if already logged in
if (isset($_SESSION['admin_id'])) {
    header("Location: /admin/index.php");
    exit;
}
if (isset($_SESSION['user_id'])) {
    header("Location: /user/report.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RescueRoute AI - Unified Portal</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/css/style.css">
</head>
<body>
    <div class="landing-container" style="justify-content: center; text-align: center;">
        <div style="margin-bottom: 40px;">
            <h1 style="font-size: 32px; letter-spacing: -0.5px;">RescueRoute AI</h1>
            <p class="subtitle">Official Emergency Response & Dispatch Portal</p>
        </div>
        
        <div class="portal-paths" style="display: flex; flex-direction: column; gap: 16px;">
            <div class="path-card" style="padding: 24px; border: 1px solid var(--border-color); border-radius: 16px; transition: transform 0.2s;">
                <h3 style="margin-bottom: 8px;">Citizen Portal</h3>
                <p style="font-size: 13px; color: #666; margin-bottom: 20px;">Report an emergency, request medical aid, or get food/water supplies.</p>
                <a href="/user/report.php" class="btn-primary">Report Emergency</a>
                <div style="margin-top: 12px; font-size: 13px;">
                    <a href="/user/login.php" style="color: var(--text-primary); text-decoration: none; font-weight: 500;">Login</a>
                    <span style="color: #ccc; margin: 0 8px;">|</span>
                    <a href="/user/signup.php" style="color: var(--text-primary); text-decoration: none; font-weight: 500;">Sign Up</a>
                </div>
            </div>

            <div class="path-card" style="padding: 24px; background: #2c3e50; color: white; border-radius: 16px;">
                <h3 style="margin-bottom: 8px;">Evacuator Teams</h3>
                <p style="font-size: 13px; color: #bdc3c7; margin-bottom: 20px;">Field response teams: login to see your active assignments and mission details.</p>
                <a href="/evacuator/login.php" class="btn-primary" style="background: #34495e; color: white; border: 1px solid #7f8c8d;">Team Login</a>
            </div>

            <div class="path-card" style="padding: 24px; background: #1a1a1a; color: white; border-radius: 16px;">
                <h3 style="margin-bottom: 8px;">Authority Dispatch</h3>
                <p style="font-size: 13px; color: #aaa; margin-bottom: 20px;">Manage reporting queue, track incidents, and coordinate response teams.</p>
                <a href="/admin/login.php" class="btn-primary" style="background: white; color: black; border: none;">Admin Login</a>
            </div>
        </div>

        <p style="margin-top: 40px; font-size: 11px; color: #ccc;">Secure Civic-Tech Infrastructure &copy; 2026</p>
    </div>
</body>
</html>
