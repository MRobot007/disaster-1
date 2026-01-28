lucide.createIcons();

const micBtn = document.getElementById('micBtn');
const camBtn = document.getElementById('camBtn');
const cameraOverlay = document.getElementById('cameraOverlay');
const video = document.getElementById('video');
const canvas = document.getElementById('canvas');
const captureBtn = document.getElementById('captureBtn');
const confirmBtn = document.getElementById('confirmBtn');
const closeCam = document.getElementById('closeCam');
const photoPreview = document.getElementById('photoPreview');
const transcriptionText = document.getElementById('transcriptionText');
const chips = document.querySelectorAll('.chip');
const submitBtn = document.getElementById('submitBtn');
const msgBox = document.getElementById('msgBox');

let selectedChips = [];
let transcription = '';
let isListening = false;
let userLocation = null;
let capturedPhoto = null;
let stream = null;

// Chip toggle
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
        transcriptionText.style.display = 'block';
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

    recognition.onerror = () => {
        isListening = false;
        micBtn.classList.remove('active');
        alert('Speech recognition error.');
    };
} else {
    micBtn.style.opacity = '0.5';
    micBtn.title = 'Speech API not supported';
}

// Camera Logic
camBtn.addEventListener('click', async () => {
    try {
        stream = await navigator.mediaDevices.getUserMedia({ video: { facingMode: 'environment' }, audio: false });
        video.srcObject = stream;
        cameraOverlay.style.display = 'flex';
        video.style.display = 'block';
        photoPreview.style.display = 'none';
        captureBtn.style.display = 'flex';
        confirmBtn.style.display = 'none';
    } catch (err) {
        alert('Camera access denied.');
    }
});

closeCam.addEventListener('click', () => {
    stopCamera();
    cameraOverlay.style.display = 'none';
});

function stopCamera() {
    if (stream) {
        stream.getTracks().forEach(track => track.stop());
    }
}

captureBtn.addEventListener('click', () => {
    canvas.width = video.videoWidth;
    canvas.height = video.videoHeight;
    canvas.getContext('2d').drawImage(video, 0, 0);
    const data = canvas.toDataURL('image/jpeg', 0.8);
    photoPreview.src = data;
    video.style.display = 'none';
    photoPreview.style.display = 'block';
    captureBtn.style.display = 'none';
    confirmBtn.style.display = 'flex';
});

confirmBtn.addEventListener('click', () => {
    capturedPhoto = photoPreview.src;
    camBtn.classList.add('active');
    stopCamera();
    cameraOverlay.style.display = 'none';
});

// Get Location
function getLocation() {
    return new Promise((resolve, reject) => {
        if (!navigator.geolocation) {
            reject('Geolocation not supported');
            return;
        }
        navigator.geolocation.getCurrentPosition(
            (pos) => resolve({ lat: pos.coords.latitude, lng: pos.coords.longitude }),
            (err) => reject('Location access is required to send help.'),
            { timeout: 10000 }
        );
    });
}

// Submit Report
submitBtn.addEventListener('click', async () => {
    submitBtn.disabled = true;
    submitBtn.innerText = 'Sending...';
    msgBox.innerHTML = '';

    try {
        const location = await getLocation();

        if (!transcription && selectedChips.length === 0 && !capturedPhoto) {
            throw new Error('Please describe your emergency, select categories, or take a photo.');
        }

        const response = await fetch('/api/report.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({
                voice_text: transcriptionText.value,
                selected_chips: selectedChips,
                lat: location.lat,
                lng: location.lng,
                photo_base64: capturedPhoto,
                timestamp: new Date().toISOString()
            })
        });

        const res = await response.json();
        if (res.success) {
            msgBox.innerHTML = `<div class="success-message">${res.message}</div>`;
            transcriptionText.value = '';
            transcriptionText.style.display = 'none';
            selectedChips = [];
            capturedPhoto = null;
            camBtn.classList.remove('active');
            chips.forEach(c => c.classList.remove('selected'));
        } else {
            throw new Error(res.error || 'Failed to send report.');
        }
    } catch (err) {
        msgBox.innerHTML = `<div class="error-message">${err.message || err}</div>`;
    } finally {
        submitBtn.disabled = false;
        submitBtn.innerText = 'I Need Help';
    }
});
