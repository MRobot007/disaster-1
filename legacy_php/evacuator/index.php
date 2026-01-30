<?php
require_once '../includes/auth.php';
require_evacuator();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Team Dashboard - RescueRoute AI</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../css/style.css">
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        .task-list {
            display: flex;
            flex-direction: column;
            gap: 24px;
            width: 100%;
        }
    </style>
</head>
<body>
    <div class="container" style="padding-bottom: 40px;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 32px; padding-top: 20px;">
            <div>
                <h1 class="title" style="margin: 0; text-align: left;">Active Dispatch</h1>
                <p style="font-size: 16px; color: var(--text-secondary); margin-top: 4px;">Emergency Response Tasks</p>
            </div>
            <a href="../logout.php" class="icon-btn-clay" style="width: 44px; height: 44px;" title="Logout">
                <i data-lucide="log-out" size="20"></i>
            </a>
        </div>

        <div id="taskList" class="task-list">
            <div style="text-align: center; padding: 40px; color: var(--text-secondary);">Checking for assigned tasks...</div>
        </div>
    </div>

    <script>
        async function fetchTasks() {
            try {
                const response = await fetch('../api/evacuator/tasks.php');
                const result = await response.json();
                if (result.success) {
                    renderTasks(result.data);
                }
            } catch (err) { console.error(err); }
        }

        function renderTasks(tasks) {
            const list = document.getElementById('taskList');
            if (tasks.length === 0) {
                list.innerHTML = `
                    <div class="slab" style="text-align: center; padding: 48px 24px;">
                        <div style="margin-bottom: 24px; width: 80px; height: 80px; background: var(--clay-surface); border-radius: 50%; display: flex; align-items: center; justify-content: center; box-shadow: var(--clay-outer), var(--clay-inner); margin: 0 auto 20px;">
                            <i data-lucide="check-circle" size="40" style="color: #059669;"></i>
                        </div>
                        <h2 style="font-size: 20px; font-weight: 600; color: var(--text-primary); margin-bottom: 8px;">All Clear</h2>
                        <p style="font-size: 15px; color: var(--text-secondary); line-height: 1.5;">No active tasks assigned to your team at the moment.</p>
                    </div>
                `;
                lucide.createIcons();
                return;
            }

            list.innerHTML = tasks.map(t => `
                <div class="slab">
                    <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 12px;">
                        <div>
                            <span style="font-size: 12px; font-weight: 700; text-transform: uppercase; color: var(--emergency-red); letter-spacing: 0.5px;">${t.severity} PRIORITY</span>
                            <h2 style="margin: 4px 0 0; font-size: 24px; font-weight: 600;">${t.help_type}</h2>
                        </div>
                        <span style="font-size: 13px; color: var(--text-secondary);">${new Date(t.timestamp).toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'})}</span>
                    </div>
                    
                    <p style="font-size: 16px; line-height: 1.5; color: var(--text-primary); margin-bottom: 20px;">
                        ${t.voice_text || 'No additional description provided.'}
                    </p>
                    
                    <div style="margin-bottom: 24px; padding: 16px; background: rgba(0,0,0,0.02); border-radius: 16px; display: flex; align-items: center; gap: 12px;">
                        <div style="width: 40px; height: 40px; background: var(--clay-surface); border-radius: 50%; display: flex; align-items: center; justify-content: center; box-shadow: var(--clay-outer), var(--clay-inner);">
                            <i data-lucide="users" size="18" style="color: var(--text-secondary);"></i>
                        </div>
                        <div>
                            <span style="font-size: 13px; color: var(--text-secondary); display: block;">Estimated Impact</span>
                            <span style="font-size: 16px; font-weight: 600;">${t.people} ${t.people == 1 ? 'person' : 'people'} affected</span>
                        </div>
                    </div>

                    <div style="display: flex; flex-direction: column; gap: 16px;">
                        <a href="https://www.google.com/maps?q=${t.lat},${t.lng}" target="_blank" class="btn-clay-neutral" style="text-decoration: none; display: flex; align-items: center; justify-content: center; background: #222; color: white;">
                            <i data-lucide="navigation" size="20" style="margin-right: 10px;"></i>
                            Navigate to Location
                        </a>

                        <button onclick="resolveTask(${t.id})" class="btn-clay-neutral" style="display: flex; align-items: center; justify-content: center; border: 2px solid #059669; color: #059669; background: transparent; box-shadow: none;">
                            <i data-lucide="check-circle" size="20" style="margin-right: 10px;"></i>
                            Mark as Resolved
                        </button>
                    </div>
                </div>
            `).join('');
            lucide.createIcons();
        }

        async function resolveTask(id) {
            if (!confirm('Are you sure you have completed this task?')) return;
            
            try {
                const response = await fetch('../api/admin/update_status.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ id, status: 'resolved' })
                });
                const result = await response.json();
                if (result.success) {
                    fetchTasks();
                }
            } catch (err) { console.error(err); }
        }

        fetchTasks();
        setInterval(fetchTasks, 5000);
    </script>
</body>
</html>