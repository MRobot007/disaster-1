<?php
require_once '../includes/auth.php';
require_user();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Report Emergency - RescueRoute AI</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/css/style.css">
    <script src="https://unpkg.com/lucide@latest"></script>
</head>
<body>
    <div class="container">
        <div style="display: flex; justify-content: space-between; align-items: start;">
            <div>
                <h1>RescueRoute AI</h1>
                <p class="subtitle">Emergency Response System</p>
            </div>
            <a href="/logout.php" style="font-size: 10px; color: #ccc; text-decoration: none;">Logout</a>
        </div>

        <div class="mic-section">
            <div id="micBtn" class="mic-button">
                <i data-lucide="mic" size="32"></i>
            </div>
            <div id="camBtn" class="mic-button">
                <i data-lucide="camera" size="32"></i>
            </div>
        </div>

        <div id="cameraOverlay" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: black; z-index: 1000; flex-direction: column;">
            <div style="display: flex; justify-content: flex-end; padding: 16px;">
                <button id="closeCam" style="background: none; border: none; color: white;"><i data-lucide="x" size="24"></i></button>
            </div>
            <div style="flex: 1; display: flex; align-items: center; justify-content: center; overflow: hidden;">
                <video id="video" autoplay playsinline style="width: 100%; height: 100%; object-fit: cover;"></video>
                <canvas id="canvas" style="display: none;"></canvas>
                <img id="photoPreview" style="display: none; width: 100%; height: 100%; object-fit: cover;">
            </div>
            <div style="padding: 32px; display: flex; justify-content: center; gap: 24px; background: rgba(0,0,0,0.5);">
                <button id="captureBtn" class="mic-button" style="background: white;"><i data-lucide="camera" size="32" color="black"></i></button>
                <button id="confirmBtn" class="mic-button" style="display: none; background: #2b8a3e; color: white;"><i data-lucide="check" size="32"></i></button>
            </div>
        </div>

        <p class="supporting-text" style="text-align: center; font-size: 14px; margin-bottom: 24px; color: #666;">
            Tap once and speak or select the type of help you need.
        </p>

        <div class="chips-container" id="chipsContainer">
            <div class="chip" data-value="Medical">Medical</div>
            <div class="chip" data-value="Trapped">Trapped</div>
            <div class="chip" data-value="Food">Food</div>
            <div class="chip" data-value="Water">Water</div>
        </div>

        <textarea id="transcriptionText" class="transcription-area" style="display: none;" placeholder="Listening..."></textarea>

        <div id="msgBox"></div>

        <button id="submitBtn" class="btn-primary">I Need Help</button>
    </div>

    <script src="/js/script.js"></script>
</body>
</html>
