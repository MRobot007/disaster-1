<?php
require_once '../includes/auth.php';
redirect_if_admin_logged_in();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - RescueRoute AI</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div class="container" style="justify-content: center; min-height: 100vh;">
        <div style="width: 100%; text-align: center; margin-bottom: 40px;">
            <h1 class="title">Admin Access</h1>
            <p class="subtitle">Enter your credentials to manage reports</p>
        </div>

        <form id="adminLoginForm" style="width: 100%;">
            <div style="margin-bottom: 24px;">
                <label style="display: block; font-size: 14px; font-weight: 500; color: var(--text-secondary); margin-bottom: 8px; padding-left: 8px;">Username / Admin ID</label>
                <input type="text" id="username" class="input-clay" required placeholder="admin01">
            </div>

            <div style="margin-bottom: 32px;">
                <label style="display: block; font-size: 14px; font-weight: 500; color: var(--text-secondary); margin-bottom: 8px; padding-left: 8px;">Password</label>
                <input type="password" id="password" class="input-clay" required placeholder="••••••••">
            </div>

            <button type="submit" class="btn-clay-neutral">Authenticate</button>
        </form>
        
        <p style="margin-top: 40px;">
            <a href="/" style="font-size: 14px; color: var(--text-secondary); text-decoration: none;">Back to Citizen Portal</a>
        </p>
    </div>

    <script>
        document.getElementById('adminLoginForm').addEventListener('submit', async (e) => {
            e.preventDefault();
            const btn = e.target.querySelector('button');
            const email = document.getElementById('username').value;
            const password = document.getElementById('password').value;

            btn.disabled = true;
            btn.innerText = 'Authenticating...';

            try {
                const response = await fetch('../api/auth/login.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ email, password, role: 'admin' })
                });
                const result = await response.json();
                if (result.success) {
                    window.location.href = 'index.php';
                } else {
                    alert(result.error || 'Authentication failed');
                    btn.disabled = false;
                    btn.innerText = 'Authenticate';
                }
            } catch (err) {
                alert('An error occurred. Please try again.');
                btn.disabled = false;
                btn.innerText = 'Authenticate';
            }
        });
    </script>
</body>
</html>
