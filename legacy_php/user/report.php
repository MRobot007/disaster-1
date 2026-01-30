<?php
require_once '../includes/auth.php';
require_user();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RescueRoute AI - Emergency</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/css/style.css">
    <script src="https://unpkg.com/lucide@latest"></script>
</head>
<body>
    <div class="container">
        <header style="width: 100%; margin-bottom: 32px; display: flex; justify-content: space-between; align-items: center;">
            <div style="text-align: left;">
                <h1 class="title" style="margin:0; text-align: left; font-size: 28px;">RescueRoute AI</h1>
                <p class="subtitle" style="margin:0; text-align: left; font-size: 14px;">Emergency Response System</p>
            </div>
            <a href="/user/status.php" class="icon-btn-clay" style="width: 44px; height: 44px;" title="View Status">
                <i data-lucide="activity" size="20"></i>
            </a>
        </header>

        <button id="submitBtn" class="btn-emergency">I Need Help</button>
        <p class="instruction-text">Tap once and speak or select the type of help you need.</p>

        <div class="action-row">
            <button id="micBtn" class="icon-btn-clay" title="Voice Input">
                <i data-lucide="mic" size="24"></i>
            </button>
            <button id="startCameraBtn" class="icon-btn-clay" title="Capture Evidence">
                <i data-lucide="camera" size="24"></i>
            </button>
        </div>

        <div id="cameraSection" class="hidden" style="width: 100%; margin-bottom: 24px;">
            <div id="cameraPreview" class="camera-preview-clay">
                <i data-lucide="camera" size="48" style="color: #ccc;"></i>
                <video id="cameraVideo" autoplay playsinline style="display: none; width: 100%; height: 100%; object-fit: cover;"></video>
                <canvas id="cameraCanvas" style="display: none;"></canvas>
            </div>
            <div style="display: flex; gap: 16px;">
                <button type="button" class="btn-clay-neutral" id="capturePhotoBtn" style="display: none; flex: 1; margin: 0; height: 48px; font-size: 16px;">
                    Capture
                </button>
                <button type="button" class="btn-clay-neutral" id="retakePhotoBtn" style="display: none; flex: 1; margin: 0; height: 48px; font-size: 16px;">
                    Retake
                </button>
            </div>
        </div>

        <div class="chips-grid" id="chipsContainer" style="margin-bottom: 24px;">
            <button class="chip-clay" data-value="Medical">Medical</button>
            <button class="chip-clay" data-value="Trapped">Trapped</button>
            <button class="chip-clay" data-value="Fire">Fire</button>
            <button class="chip-clay" data-value="Flood">Flood</button>
            <button class="chip-clay" data-value="Food">Food</button>
            <button class="chip-clay" data-value="Water">Water</button>
        </div>

        <div style="width: 100%; margin-bottom: 24px;">
            <textarea id="transcriptionText" class="input-clay" placeholder="Describe the situation..." style="min-height: 100px; resize: none; margin-bottom: 16px;"></textarea>
            <div style="display: flex; align-items: center; gap: 12px; padding-left: 8px;">
                <label style="font-size: 14px; color: var(--text-secondary); font-weight: 500;">People affected:</label>
                <input type="number" id="peopleCount" class="input-clay" value="1" min="1" style="width: 80px; margin: 0; padding: 8px 12px; height: 44px;">
            </div>
        </div>

        <div id="msgBox" style="width: 100%; margin-bottom: 24px;"></div>

        <footer style="margin-top: auto; padding-bottom: 24px; width: 100%; text-align: center;">
            <a href="/logout.php" style="font-size: 14px; color: var(--text-secondary); text-decoration: none; font-weight: 500;">Logout</a>
        </footer>
    </div>

    <script src="/js/script.js"></script>
</body>
</html>
