(function () {
    const config = window.satpamScanConfig || {};
    const alertBox = document.getElementById('scan-alert');
    const checkpointName = document.getElementById('checkpoint-name');
    const scanLatitude = document.getElementById('scan-latitude');
    const scanLongitude = document.getElementById('scan-longitude');
    const scanTime = document.getElementById('scan-time');
    const locationStatus = document.getElementById('location-status');

    let isProcessing = false;
    let html5QrCode = null;
    let scannerStarted = false;

    function showAlert(type, message) {
        alertBox.className = `alert alert-${type}`;
        alertBox.textContent = message;
    }

    function updateStatus(message) {
        locationStatus.textContent = message;
    }

    async function postJson(url, payload) {
        const response = await fetch(url, {
            method: 'POST',
            headers: {
                'Accept': 'application/json',
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': config.csrfToken,
            },
            body: JSON.stringify(payload),
        });

        const data = await response.json().catch(() => ({}));

        if (!response.ok) {
            throw new Error(data.message || 'Request gagal diproses.');
        }

        return data;
    }

    function getCurrentPosition() {
        return new Promise((resolve, reject) => {
            if (!navigator.geolocation) {
                reject(new Error('Browser tidak mendukung GPS/geolocation.'));
                return;
            }

            navigator.geolocation.getCurrentPosition(resolve, reject, {
                enableHighAccuracy: true,
                timeout: 15000,
                maximumAge: 0,
            });
        });
    }

    async function stopScanner() {
        if (html5QrCode && scannerStarted) {
            await html5QrCode.stop();
            scannerStarted = false;
        }
    }

    async function handleQrScan(qrData) {
        if (isProcessing) {
            return;
        }

        isProcessing = true;
        showAlert('info', 'QR terbaca. Mengambil data checkpoint dan lokasi GPS...');
        updateStatus('Memproses...');

        try {
            await stopScanner();

            const checkpointResponse = await postJson(config.checkpointUrl, {
                qr_data: qrData,
            });

            const checkpoint = checkpointResponse.checkpoint;
            checkpointName.textContent = `${checkpoint.code} - ${checkpoint.location_name}`;

            const position = await getCurrentPosition();
            const latitude = position.coords.latitude;
            const longitude = position.coords.longitude;
            const waktuScan = new Date().toISOString();

            scanLatitude.textContent = latitude.toFixed(7);
            scanLongitude.textContent = longitude.toFixed(7);
            scanTime.textContent = new Date(waktuScan).toLocaleString();

            const storeResponse = await postJson(config.storeUrl, {
                checkpoint_id: checkpoint.id,
                latitude: latitude,
                longitude: longitude,
                waktu_scan: waktuScan,
            });

            const patrolLog = storeResponse.patrol_log;
            updateStatus(patrolLog.location_status);

            showAlert(
                patrolLog.is_location_valid ? 'success' : 'warning',
                `${storeResponse.message} Jarak dari checkpoint: ${patrolLog.distance_from_checkpoint} meter.`
            );
        } catch (error) {
            showAlert('danger', error.message);
            updateStatus('Gagal');
            isProcessing = false;
        }
    }

    async function startScanner() {
        if (config.initialQrData) {
            await handleQrScan(config.initialQrData);
            return;
        }

        html5QrCode = new Html5Qrcode('qr-reader');

        await html5QrCode.start(
            { facingMode: 'environment' },
            {
                fps: 10,
                qrbox: { width: 250, height: 250 },
            },
            handleQrScan
        );

        scannerStarted = true;
        showAlert('secondary', 'Scanner aktif. Silakan arahkan kamera ke QR Code checkpoint.');
    }

    document.addEventListener('DOMContentLoaded', function () {
        startScanner().catch(function (error) {
            showAlert('danger', error.message || 'Scanner gagal dijalankan.');
        });
    });
})();
