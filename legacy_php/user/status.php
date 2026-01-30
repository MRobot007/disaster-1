<?php
require_once '../includes/auth.php';
require_user();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Status - RescueRoute AI</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../css/style.css">
    <script src="https://unpkg.com/lucide@latest"></script>
</head>
<body>
    <div class="container" style="justify-content: center; min-height: 100vh;">
        <header style="width: 100%; position: absolute; top: 24px; left: 0; padding: 0 24px; display: flex; justify-content: space-between; align-items: center;">
            <div style="text-align: left;">
                <h1 class="title" style="margin:0; text-align: left; font-size: 24px;">RescueRoute AI</h1>
            </div>
            <a href="/logout.php" style="font-size: 14px; color: var(--text-secondary); text-decoration: none; font-weight: 500;">Logout</a>
        </header>

        <div id="statusSlab" class="slab" style="width: 100%; padding: 40px 24px; align-items: center; text-align: center;">
            <div id="statusIcon" style="margin-bottom: 24px; width: 80px; height: 80px; background: var(--clay-surface); border-radius: 50%; display: flex; align-items: center; justify-content: center; box-shadow: var(--clay-outer), var(--clay-inner);">
                <!-- Icon will be injected here -->
            </div>
            <h2 id="statusMessage" style="font-size: 24px; font-weight: 600; color: var(--text-primary); margin-bottom: 12px; line-height: 1.3;">Checking status...</h2>
            <p id="statusSubtitle" style="font-size: 16px; color: var(--text-secondary); line-height: 1.5;">Please stay calm. Updates will appear here.</p>
        </div>

        <div style="width: 100%; margin-top: 32px;">
            <a href="report.php" class="btn-clay-neutral" style="text-decoration: none; display: flex; align-items: center; justify-content: center;">
                Submit New Report
            </a>
        </div>

        <footer style="position: absolute; bottom: 24px; width: 100%; text-align: center;">
            <p style="font-size: 12px; color: var(--text-secondary); opacity: 0.6;">Automatic updates every 8 seconds</p>
        </footer>
    </div>

    <script>
        const statusMessage = document.getElementById('statusMessage');
        const statusSubtitle = document.getElementById('statusSubtitle');
        const statusIcon = document.getElementById('statusIcon');

        const messages = {
            'pending': {
                title: "Your request is pending.",
                sub: "We have received your report and are prioritizing it.",
                icon: "clock",
                color: "#666"
            },
            'in_progress': {
                title: "Help is on the way.",
                sub: "An emergency team has been dispatched to your location.",
                icon: "shield-check",
                color: "var(--emergency-red)"
            },
            'resolved': {
                title: "This request has been resolved.",
                sub: "The emergency team has marked this situation as handled.",
                icon: "check-circle",
                color: "#059669"
            },
            'none': {
                title: "No active requests.",
                sub: "You haven't submitted any emergency reports recently.",
                icon: "info",
                color: "#666"
            }
        };

        async function updateStatus() {
            try {
                const response = await fetch('../api/user/status.php');
                const result = await response.json();
                
                if (result.success) {
                    const data = messages[result.status] || messages['none'];
                    statusMessage.innerText = data.title;
                    statusSubtitle.innerText = data.sub;
                    statusIcon.innerHTML = `<i data-lucide="${data.icon}" size="40" style="color: ${data.color}"></i>`;
                    lucide.createIcons();
                }
            } catch (err) {
                console.error('Failed to fetch status:', err);
            }
        }

        updateStatus();
        setInterval(updateStatus, 8000);
    </script>
</body>
</html>
