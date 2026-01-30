lucide.createIcons();

const micBtn = document.getElementById('micBtn');
const transcriptionText = document.getElementById('transcriptionText');
const chips = document.querySelectorAll('.chip-clay');
const peopleInput = document.getElementById('peopleCount');
const submitBtn = document.getElementById('submitBtn');
const msgBox = document.getElementById('msgBox');

// Camera Elements
const cameraSection = document.getElementById('cameraSection');
const cameraPreview = document.getElementById('cameraPreview');
const startCameraBtn = document.getElementById('startCameraBtn');
const capturePhotoBtn = document.getElementById('capturePhotoBtn');
const retakePhotoBtn = document.getElementById('retakePhotoBtn');

let selectedChips = [];
let transcription = '';
let isListening = false;
let capturedImage = null;
let stream = null;

// IndexedDB for Offline Queue
const dbName = "RescueRouteDB";
const storeName = "offlineReports";

function openDB() {
    return new Promise((resolve, reject) => {
        const request = indexedDB.open(dbName, 1);
        request.onupgradeneeded = (e) => {
            const db = e.target.result;
            if (!db.objectStoreNames.contains(storeName)) {
                db.createObjectStore(storeName, { keyPath: "id", autoIncrement: true });
            }
        };
        request.onsuccess = () => resolve(request.result);
        request.onerror = () => reject(request.error);
    });
}

async function addToQueue(report) {
    const db = await openDB();
    const tx = db.transaction(storeName, "readwrite");
    tx.objectStore(storeName).add(report);
}

// Camera handling
if (startCameraBtn) {
    const getCameraElements = () => ({
        video: document.getElementById('cameraVideo'),
        canvas: document.getElementById('cameraCanvas')
    });

    startCameraBtn.onclick = async () => {
        cameraSection.classList.remove('hidden');
        const { video } = getCameraElements();
        try {
            stream = await navigator.mediaDevices.getUserMedia({ 
                video: { facingMode: 'environment' }, 
                audio: false 
            });
            video.srcObject = stream;
            video.style.display = 'block';
            const icon = cameraPreview.querySelector('[data-lucide="camera"]');
            if (icon) icon.style.display = 'none';
            
            startCameraBtn.classList.add('active');
            capturePhotoBtn.style.display = 'flex';
            retakePhotoBtn.style.display = 'none';
        } catch (err) {
            alert('Could not access camera: ' + err.message);
        }
    };

    capturePhotoBtn.onclick = () => {
        const { video, canvas } = getCameraElements();
        const context = canvas.getContext('2d');
        canvas.width = video.videoWidth;
        canvas.height = video.videoHeight;
        context.drawImage(video, 0, 0, canvas.width, canvas.height);
        capturedImage = canvas.toDataURL('image/jpeg');
        video.style.display = 'none';
        cameraPreview.innerHTML = `<img src="${capturedImage}" alt="Captured" style="width:100%; height:100%; object-fit:cover;">`;
        if (stream) stream.getTracks().forEach(track => track.stop());
        capturePhotoBtn.style.display = 'none';
        retakePhotoBtn.style.display = 'flex';
    };

    retakePhotoBtn.onclick = () => {
        capturedImage = null;
        cameraPreview.innerHTML = `
            <i data-lucide="camera" size="48" style="color: #ccc;"></i>
            <video id="cameraVideo" autoplay playsinline style="display: none; width: 100%; height: 100%; object-fit: cover;"></video>
            <canvas id="cameraCanvas" style="display: none;"></canvas>
        `;
        lucide.createIcons();
        startCameraBtn.onclick();
    };
}

// Chip toggle (clay style)
chips.forEach(chip => {
    chip.addEventListener('click', () => {
        const val = chip.getAttribute('data-value');
        if (selectedChips.includes(val)) {
            selectedChips = selectedChips.filter(c => c !== val);
            chip.classList.remove('selected');
        } else {
            selectedChips.push(val);
            chip.classList.add('selected');
        }
    });
});

// Speech API
const SpeechRecognition = window.SpeechRecognition || window.webkitSpeechRecognition;
if (SpeechRecognition) {
    const recognition = new SpeechRecognition();
    recognition.continuous = true;
    recognition.interimResults = true;

    micBtn.addEventListener('click', () => {
        if (isListening) {
            recognition.stop();
        } else {
            recognition.start();
        }
    });

    recognition.onstart = () => {
        isListening = true;
        micBtn.classList.add('active');
        transcriptionText.value = "";
    };

    recognition.onresult = (event) => {
        let current = '';
        for (let i = event.resultIndex; i < event.results.length; i++) {
            current += event.results[i][0].transcript;
        }
        transcription = current;
        transcriptionText.value = transcription;
    };

    recognition.onend = () => {
        isListening = false;
        micBtn.classList.remove('active');
    };
}

// Get Location
function getLocation() {
    return new Promise((resolve, reject) => {
        if (!navigator.geolocation) {
            reject('Geolocation not supported');
            return;
        }
        navigator.geolocation.getCurrentPosition(
            (pos) => resolve({ lat: pos.coords.latitude, lng: pos.coords.longitude }),
            (err) => reject('Location access is required for emergency dispatch.'),
            { timeout: 10000, enableHighAccuracy: true }
        );
    });
}

// Submit Report
submitBtn.addEventListener('click', async () => {
    submitBtn.disabled = true;
    const originalText = submitBtn.innerText;
    submitBtn.innerText = 'Transmitting...';
    msgBox.innerHTML = '';

    try {
        const location = await getLocation();

        if (selectedChips.length === 0) {
            throw new Error('Please select at least one category.');
        }

        const reportData = {
            voice_text: transcriptionText.value,
            selected_chips: selectedChips,
            people: parseInt(peopleInput.value) || 1,
            lat: location.lat,
            lng: location.lng,
            image: capturedImage,
            timestamp: new Date().toISOString(),
            idempotency_key: crypto.randomUUID()
        };

        if (!navigator.onLine) {
            await addToQueue(reportData);
            msgBox.innerHTML = `<div style="color: var(--text-secondary); padding: 10px; background: var(--clay-surface); border-radius: 20px; text-align: center; box-shadow: inset 0 2px 4px rgba(0,0,0,0.05);">Offline: Report queued for sync.</div>`;
            setTimeout(() => window.location.href = '/user/status.php', 2000);
            return;
        }

        const response = await fetch('/api/report.php', {
            method: 'POST',
            headers: { 
                'Content-Type': 'application/json',
                'Idempotency-Key': reportData.idempotency_key
            },
            body: JSON.stringify(reportData)
        });

        const res = await response.json();
        if (res.success) {
            msgBox.innerHTML = `<div style="color: #2b8a3e; padding: 12px; background: #ebfbee; border-radius: 20px; text-align: center; font-weight: 500;">Report sent successfully.</div>`;
            setTimeout(() => window.location.href = '/user/status.php', 1500);
        } else {
            throw new Error(res.error || 'Failed to send report.');
        }
    } catch (err) {
        msgBox.innerHTML = `<div style="color: var(--emergency-red); padding: 12px; background: rgba(155, 28, 28, 0.05); border-radius: 20px; text-align: center; font-weight: 500;">${err.message || err}</div>`;
        submitBtn.disabled = false;
        submitBtn.innerText = originalText;
    }
});
