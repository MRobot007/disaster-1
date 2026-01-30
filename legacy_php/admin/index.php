<?php
require_once '../includes/auth.php';
require_admin();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - RescueRoute AI</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../css/style.css">
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        /* Modal Styles with Clay look */
        .modal { display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.2); z-index: 1000; align-items: center; justify-content: center; backdrop-filter: blur(4px); }
        .modal-content { 
            background: var(--bg-color); 
            padding: 32px; 
            border-radius: var(--radius-clay); 
            width: 90%; 
            max-width: 380px; 
            box-shadow: 0 20px 40px rgba(0,0,0,0.1), var(--clay-inner);
            display: flex;
            flex-direction: column;
            gap: 16px;
        }
        .evac-list { 
            margin-top: 16px; 
            max-height: 300px; 
            overflow-y: auto; 
            display: flex;
            flex-direction: column;
            gap: 12px;
            padding: 4px;
        }
        .evac-item { 
            display: flex; 
            justify-content: space-between; 
            align-items: center; 
            padding: 16px; 
            background: var(--clay-surface);
            border-radius: var(--radius-chip);
            box-shadow: var(--clay-outer), var(--clay-inner);
            cursor: pointer; 
            transition: all 0.2s; 
        }
        .evac-item:active { box-shadow: var(--clay-pressed); transform: translateY(1px); }
        .evac-item.busy { opacity: 0.5; cursor: not-allowed; }
    </style>
</head>
<body>
    <div class="container">
        <header style="width: 100%; margin-bottom: 32px; display: flex; justify-content: space-between; align-items: start;">
            <div>
                <h1 class="title" style="margin:0; text-align: left; font-size: 28px;">Command</h1>
                <p class="subtitle" style="margin:0; text-align: left; font-size: 14px;">Admin Control Center</p>
            </div>
            <a href="../logout.php" class="icon-btn-clay" style="width: 44px; height: 44px;" title="Logout">
                <i data-lucide="log-out" size="18"></i>
            </a>
        </header>

        <div style="width: 100%; margin-bottom: 24px;">
            <button onclick="triggerAutoAssign()" class="btn-clay-neutral" style="margin:0; height: 52px; background: #222; color: white; display: flex; align-items: center; justify-content: center;">
                <i data-lucide="zap" size="18" style="margin-right: 8px;"></i> Auto-Assign Teams
            </button>
        </div>

        <div id="emergencyList" class="slab-list">
            <!-- Data populated via JS -->
            <div style="text-align: center; padding: 40px; color: var(--text-secondary);">Loading emergencies...</div>
        </div>
    </div>

    <!-- Assign Modal -->
    <div id="assignModal" class="modal">
        <div class="modal-content">
            <h2 class="title" style="margin:0; font-size: 22px; text-align: left;">Dispatch Team</h2>
            <div id="evacList" class="evac-list">
                <!-- Teams populated via JS -->
            </div>
            <button onclick="closeModal()" class="btn-clay-neutral" style="margin-top: 16px;">Cancel</button>
        </div>
    </div>

    <script>
        let currentEmergencyId = null;

        async function fetchEmergencies() {
            try {
                const response = await fetch('../api/admin/emergencies.php');
                const result = await response.json();
                if (result.success) {
                    renderEmergencies(result.data);
                }
            } catch (err) { console.error(err); }
        }

        function renderEmergencies(data) {
            const list = document.getElementById('emergencyList');
            if (data.length === 0) {
                list.innerHTML = `<div class="slab" style="text-align: center; color: var(--text-secondary);">No active reports.</div>`;
                return;
            }
            list.innerHTML = data.map(e => `
                <div class="slab">
                    <div style="display: flex; justify-content: space-between; align-items: start;">
                        <div>
                            <span class="status-text" style="color: ${getSeverityColor(e.severity)}">${e.severity.toUpperCase()}</span>
                            <h3 style="font-size: 18px; font-weight: 600; margin-top: 4px;">${e.help_type || 'Unknown'}</h3>
                        </div>
                        <div style="text-align: right;">
                            <span style="font-size: 12px; color: var(--text-secondary);">${new Date(e.timestamp).toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'})}</span>
                        </div>
                    </div>
                    
                    <p style="font-size: 14px; color: var(--text-primary); margin: 8px 0; line-height: 1.4;">
                        ${e.voice_text || 'No description provided.'}
                    </p>

                    <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 8px; padding-top: 12px; border-top: 1px solid rgba(0,0,0,0.05);">
                        <div style="display: flex; gap: 12px; align-items: center;">
                            <a href="https://www.google.com/maps?q=${e.lat},${e.lng}" target="_blank" class="icon-btn-clay" style="width: 36px; height: 36px;" title="View Location">
                                <i data-lucide="map-pin" size="16"></i>
                            </a>
                            <span style="font-size: 13px; font-weight: 500;">${e.people} Affected</span>
                        </div>
                        
                        <div style="display: flex; gap: 8px;">
                            ${e.status === 'pending' ? `
                                <button onclick="openAssignModal(${e.id})" class="btn-clay-neutral" style="margin:0; height: 36px; width: auto; padding: 0 16px; font-size: 13px; font-weight: 600;">Assign</button>
                            ` : `
                                <span style="font-size: 13px; font-weight: 600; color: ${getStatusColor(e.status).text}">${e.status.replace('_', ' ').toUpperCase()}</span>
                            `}
                        </div>
                    </div>
                    
                    ${e.evacuator_team ? `
                        <div style="margin-top: 12px; font-size: 12px; color: var(--text-secondary); display: flex; align-items: center; gap: 6px;">
                            <i data-lucide="shield" size="12"></i>
                            Team: <strong>${e.evacuator_team}</strong>
                        </div>
                    ` : ''}
                </div>
            `).join('');
            lucide.createIcons();
        }

        function getSeverityColor(sev) {
            switch(sev.toLowerCase()) {
                case 'high': case 'critical': return 'var(--emergency-red)';
                case 'medium': return '#D97706';
                case 'low': return '#059669';
                default: return 'var(--text-secondary)';
            }
        }

        function getStatusColor(status) {
            switch(status) {
                case 'pending': return { text: '#1c7ed6' };
                case 'in_progress': return { text: '#d9480f' };
                case 'resolved': return { text: '#2b8a3e' };
                default: return { text: '#666' };
            }
        }

        async function openAssignModal(id) {
            currentEmergencyId = id;
            const modal = document.getElementById('assignModal');
            const list = document.getElementById('evacList');
            modal.style.display = 'flex';
            
            try {
                const response = await fetch('../api/admin/evacuators.php');
                const result = await response.json();
                if (result.success) {
                    list.innerHTML = result.data.map(ev => `
                        <div class="evac-item ${ev.status === 'busy' ? 'busy' : ''}" 
                             onclick="${ev.status === 'available' ? `assignEvacuator(${ev.id})` : ''}">
                            <div>
                                <strong style="font-size: 15px;">${ev.team_name}</strong><br>
                                <span style="font-size: 12px; color: var(--text-secondary);">LVL ${ev.capability_level}</span>
                            </div>
                            <span style="font-size: 12px; font-weight: 600; color: ${ev.status === 'available' ? '#2b8a3e' : '#e03131'};">
                                ${ev.status.toUpperCase()}
                            </span>
                        </div>
                    `).join('');
                }
            } catch (err) { console.error(err); }
        }

        async function assignEvacuator(evacId) {
            try {
                const response = await fetch('../api/admin/assign_evacuator.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ emergency_id: currentEmergencyId, evacuator_id: evacId })
                });
                const result = await response.json();
                if (result.success) {
                    closeModal();
                    fetchEmergencies();
                } else {
                    alert(result.error);
                }
            } catch (err) { console.error(err); }
        }

        async function triggerAutoAssign() {
            try {
                const response = await fetch('../api/admin/auto_assign.php', { method: 'POST' });
                const result = await response.json();
                if (result.success) {
                    alert(`Auto-assigned ${result.assigned_count} teams.`);
                    fetchEmergencies();
                }
            } catch (err) { console.error(err); }
        }

        function closeModal() {
            document.getElementById('assignModal').style.display = 'none';
        }

        lucide.createIcons();
        fetchEmergencies();
        setInterval(fetchEmergencies, 5000);
    </script>
</body>
</html>
