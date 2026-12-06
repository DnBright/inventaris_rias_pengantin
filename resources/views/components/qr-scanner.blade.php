@props([
    'scannerId' => 'qr-reader',
    'callbackName' => 'onQrDecoded',
    'placeholder' => 'Masukkan kode barang / QR (contoh: KB-001 atau QR-KB-001)',
])

<div class="qr-scanner-panel border rounded-3 p-3 bg-light">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
        <div class="fw-semibold small text-primary">
            <i class="bi bi-camera-video me-1"></i>Pemindai QR Code (Kamera Smartphone / Desktop)
        </div>
        <div class="d-flex gap-2">
            <button type="button" class="btn btn-primary btn-sm" id="{{ $scannerId }}-start-btn">
                <i class="bi bi-play-fill me-1"></i>Aktifkan Kamera
            </button>
            <button type="button" class="btn btn-outline-secondary btn-sm d-none" id="{{ $scannerId }}-stop-btn">
                <i class="bi bi-stop-fill me-1"></i>Hentikan
            </button>
        </div>
    </div>

    <div class="mb-2 d-none" id="{{ $scannerId }}-camera-wrap">
        <label for="{{ $scannerId }}-camera-select" class="form-label small text-muted mb-1">Pilih Kamera (Belakang / Depan)</label>
        <select id="{{ $scannerId }}-camera-select" class="form-select form-select-sm"></select>
    </div>

    <div id="{{ $scannerId }}" class="rounded-2 overflow-hidden bg-white border mb-2" style="min-height: 40px;"></div>
    <div id="{{ $scannerId }}-status" class="small text-muted mb-2">
        Klik "Aktifkan Kamera" untuk memindai QR label, atau masukkan kode manual di bawah.
    </div>

    <div class="input-group input-group-sm">
        <span class="input-group-text bg-white"><i class="bi bi-keyboard"></i></span>
        <input type="text" id="{{ $scannerId }}-manual-input" class="form-control" placeholder="{{ $placeholder }}">
        <button type="button" class="btn btn-primary" id="{{ $scannerId }}-manual-btn">
            <i class="bi bi-search me-1"></i>Cari / Tambah
        </button>
    </div>
</div>

@once
    @push('scripts')
        <script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
    @endpush
@endonce

@push('scripts')
<script>
(function() {
    const scannerId = @json($scannerId);
    const callbackName = @json($callbackName);

    const startBtn = document.getElementById(scannerId + '-start-btn');
    const stopBtn = document.getElementById(scannerId + '-stop-btn');
    const camWrap = document.getElementById(scannerId + '-camera-wrap');
    const camSelect = document.getElementById(scannerId + '-camera-select');
    const statusEl = document.getElementById(scannerId + '-status');
    const manualInput = document.getElementById(scannerId + '-manual-input');
    const manualBtn = document.getElementById(scannerId + '-manual-btn');

    let html5QrCode = null;
    let isRunning = false;
    let lastCode = '';
    let lastTime = 0;

    function notifyResult(code) {
        const clean = (code || '').trim();
        if (!clean) return;
        const now = Date.now();
        if (clean === lastCode && now - lastTime < 1800) {
            return;
        }
        lastCode = clean;
        lastTime = now;
        if (typeof window[callbackName] === 'function') {
            window[callbackName](clean);
        }
    }

    async function startCamera(deviceId) {
        if (typeof Html5Qrcode === 'undefined') {
            statusEl.innerHTML = '<span class="text-danger">Library kamera tidak dapat dimuat. Gunakan input manual kode barang.</span>';
            return;
        }
        try {
            if (!html5QrCode) {
                html5QrCode = new Html5Qrcode(scannerId);
            }
            if (isRunning) {
                await html5QrCode.stop();
                isRunning = false;
            }
            const config = { fps: 10, qrbox: { width: 220, height: 220 } };
            const cameraConfig = deviceId ? { deviceId: { exact: deviceId } } : { facingMode: 'environment' };

            await html5QrCode.start(
                cameraConfig,
                config,
                (decodedText) => {
                    statusEl.innerHTML = '<span class="text-success fw-semibold">QR Terbaca: ' + decodedText + '</span>';
                    notifyResult(decodedText);
                },
                () => {}
            );
            isRunning = true;
            startBtn.classList.add('d-none');
            stopBtn.classList.remove('d-none');
            statusEl.innerHTML = '<span class="text-primary">Kamera aktif. Arahkan ke QR Code barang...</span>';
        } catch (err) {
            statusEl.innerHTML = '<span class="text-danger">Kamera tidak tersedia atau izin ditolak (' + (err?.message || err) + '). Silakan gunakan input manual di bawah.</span>';
        }
    }

    startBtn.addEventListener('click', async () => {
        if (typeof Html5Qrcode === 'undefined') {
            statusEl.innerHTML = '<span class="text-danger">Library kamera offline. Gunakan input manual kode barang.</span>';
            return;
        }
        try {
            const devices = await Html5Qrcode.getCameras();
            if (devices && devices.length > 0) {
                camSelect.innerHTML = '';
                let preferredId = devices[0].id;
                devices.forEach((dev) => {
                    const opt = document.createElement('option');
                    opt.value = dev.id;
                    opt.textContent = dev.label || 'Kamera ' + (camSelect.length + 1);
                    if (/back|rear|environment/i.test(dev.label || '')) {
                        preferredId = dev.id;
                    }
                    camSelect.appendChild(opt);
                });
                camSelect.value = preferredId;
                camWrap.classList.remove('d-none');
                await startCamera(preferredId);
            } else {
                await startCamera(null);
            }
        } catch (err) {
            statusEl.innerHTML = '<span class="text-danger">Gagal mengakses daftar kamera. Gunakan input manual kode barang.</span>';
        }
    });

    camSelect.addEventListener('change', () => {
        if (isRunning && camSelect.value) {
            startCamera(camSelect.value);
        }
    });

    stopBtn.addEventListener('click', async () => {
        if (html5QrCode && isRunning) {
            await html5QrCode.stop();
            isRunning = false;
        }
        stopBtn.classList.add('d-none');
        startBtn.classList.remove('d-none');
        statusEl.textContent = 'Kamera dihentikan.';
    });

    manualBtn.addEventListener('click', () => {
        notifyResult(manualInput.value);
    });

    manualInput.addEventListener('keydown', (e) => {
        if (e.key === 'Enter') {
            e.preventDefault();
            notifyResult(manualInput.value);
        }
    });
})();
</script>
@endpush
