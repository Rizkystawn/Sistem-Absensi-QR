@extends('layout')

@section('page-title', 'Scan QR Absensi')

@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
<li class="breadcrumb-item active">Scan QR</li>
@endsection

@section('content')
<div class="row">
    <div class="col-12">
        <div class="text-center mb-5">
            <h2 class="mb-3">Scan QR Code Absensi</h2>
            <p class="text-muted">Gunakan kamera untuk memindai kode QR karyawan</p>
        </div>
    </div>
</div>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <!-- Scan Status Card -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-camera me-2"></i>Status Pemindaian</h5>
            </div>
            <div class="card-body">
                <div id="scanStatus" class="alert alert-info">
                    <i class="bi bi-info-circle me-2"></i>
                    Menunggu akses kamera... Pastikan memberikan izin akses kamera.
                </div>
            </div>
        </div>

        <!-- QR Scanner Card -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-qr-code-scan me-2"></i>Scanner QR Code</h5>
            </div>
            <div class="card-body text-center p-4">
                <div class="scanner-container mb-4">
                    <div id="reader" class="mx-auto" style="max-width: 400px; border-radius: 15px; overflow: hidden; box-shadow: 0 4px 20px rgba(0,0,0,0.1);"></div>
                </div>

                <div class="scanner-controls">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <button id="startScanBtn" class="btn btn-success w-100" onclick="startScanning()">
                                <i class="bi bi-play-circle me-2"></i>Mulai Scan
                            </button>
                        </div>
                        <div class="col-md-6">
                            <button id="stopScanBtn" class="btn btn-danger w-100" onclick="stopScanning()" disabled>
                                <i class="bi bi-stop-circle me-2"></i>Stop Scan
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Scan Result Card -->
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-check-circle me-2"></i>Hasil Pemindaian</h5>
            </div>
            <div class="card-body">
                <div id="result" class="scan-result">
                    <div class="empty-state text-center py-4">
                        <i class="bi bi-qr-code fs-1 text-muted mb-3"></i>
                        <h6 class="text-muted">Belum ada hasil pemindaian</h6>
                        <p class="text-muted small">Hasil scan QR akan muncul di sini</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Scans -->
        <div class="card mt-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><i class="bi bi-clock-history me-2"></i>Scan Terbaru</h5>
                <button class="btn btn-sm btn-outline-primary" onclick="clearRecentScans()">
                    <i class="bi bi-trash me-1"></i>Bersihkan
                </button>
            </div>
            <div class="card-body p-0">
                <div class="list-group list-group-flush" id="recentScans">
                    <div class="list-group-item text-center py-4">
                        <i class="bi bi-info-circle text-muted mb-2"></i>
                        <p class="text-muted mb-0 small">Belum ada scan terbaru</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://unpkg.com/html5-qrcode"></script>
<script>
let html5QrCode = null;
let isScanning = false;
let recentScans = [];

function updateScanStatus(message, type = 'info') {
    const statusEl = document.getElementById('scanStatus');
    const icons = {
        'success': 'check-circle',
        'error': 'exclamation-triangle',
        'warning': 'exclamation-circle',
        'info': 'info-circle'
    };

    statusEl.className = `alert alert-${type}`;
    statusEl.innerHTML = `<i class="bi bi-${icons[type]} me-2"></i>${message}`;
}

function startScanning() {
    if (isScanning) return;

    updateScanStatus('Memulai scanner...', 'info');

    if (!html5QrCode) {
        html5QrCode = new Html5Qrcode("reader");
    }

    html5QrCode.start(
        { facingMode: "environment" },
        {
            fps: 10,
            qrbox: { width: 250, height: 250 },
            aspectRatio: 1.0
        },
        onScanSuccess,
        onScanError
    ).then(() => {
        isScanning = true;
        document.getElementById('startScanBtn').disabled = true;
        document.getElementById('stopScanBtn').disabled = false;
        updateScanStatus('Scanner aktif. Arahkan kamera ke kode QR.', 'success');
    }).catch(err => {
        updateScanStatus('Gagal mengakses kamera: ' + err, 'error');
    });
}

function stopScanning() {
    if (!isScanning || !html5QrCode) return;

    html5QrCode.stop().then(() => {
        isScanning = false;
        document.getElementById('startScanBtn').disabled = false;
        document.getElementById('stopScanBtn').disabled = true;
        updateScanStatus('Scanner dihentikan.', 'warning');
    }).catch(err => {
        console.error('Error stopping scanner:', err);
    });
}

function onScanSuccess(decodedText, decodedResult) {
    // Prevent duplicate scans
    if (recentScans.includes(decodedText)) {
        updateScanStatus('QR Code sudah di-scan sebelumnya.', 'warning');
        return;
    }

    updateScanStatus('QR Code terdeteksi! Memproses...', 'success');

    // Show detected QR
    document.getElementById('result').innerHTML = `
        <div class="alert alert-success">
            <i class="bi bi-check-circle-fill me-2"></i>
            <strong>QR Code Terdeteksi!</strong><br>
            <code class="mt-2 d-block">${decodedText}</code>
            <div class="mt-3">
                <div class="spinner-border spinner-border-sm me-2" role="status"></div>
                Mengirim data ke server...
            </div>
        </div>
    `;

    // Send to server
    fetch("{{ route('qr.absen') }}", {
        method: "POST",
        headers: {
            "Content-Type": "application/json",
            "X-CSRF-TOKEN": "{{ csrf_token() }}"
        },
        body: JSON.stringify({ qrcode: decodedText })
    })
    .then(response => response.json())
    .then(data => {
        let resultHtml = '';

        if (data.success) {
            resultHtml = `
                <div class="alert alert-success">
                    <i class="bi bi-check-circle-fill me-2"></i>
                    <strong>Absensi Berhasil!</strong><br>
                    <span class="mt-2 d-block">${data.message}</span>
                </div>
            `;
            addToRecentScans(decodedText, 'success', data.message);
        } else {
            resultHtml = `
                <div class="alert alert-danger">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>
                    <strong>Gagal!</strong><br>
                    <span class="mt-2 d-block">${data.message}</span>
                </div>
            `;
            addToRecentScans(decodedText, 'error', data.message);
        }

        document.getElementById('result').innerHTML = resultHtml;
        updateScanStatus('Siap untuk scan berikutnya.', 'info');
    })
    .catch(err => {
        console.error('Error:', err);
        const errorHtml = `
            <div class="alert alert-danger">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>
                <strong>Kesalahan Koneksi!</strong><br>
                <span class="mt-2 d-block">Tidak dapat terhubung ke server. Silakan coba lagi.</span>
            </div>
        `;
        document.getElementById('result').innerHTML = errorHtml;
        updateScanStatus('Kesalahan koneksi ke server.', 'error');
        addToRecentScans(decodedText, 'error', 'Kesalahan koneksi');
    });
}

function onScanError(error) {
    // Scan errors are normal, don't show them
    console.log('Scan error:', error);
}

function addToRecentScans(qrCode, status, message) {
    recentScans.unshift(qrCode);
    if (recentScans.length > 10) {
        recentScans = recentScans.slice(0, 10);
    }

    const scansContainer = document.getElementById('recentScans');
    const statusIcon = status === 'success' ? 'check-circle' : 'x-circle';
    const statusColor = status === 'success' ? 'success' : 'danger';

    const scanItem = document.createElement('div');
    scanItem.className = 'list-group-item';
    scanItem.innerHTML = `
        <div class="d-flex align-items-center">
            <i class="bi bi-${statusIcon} text-${statusColor} me-3"></i>
            <div class="flex-grow-1">
                <code class="text-break">${qrCode}</code>
                <br>
                <small class="text-muted">${message}</small>
            </div>
            <small class="text-muted">${new Date().toLocaleTimeString()}</small>
        </div>
    `;

    // Remove empty state if exists
    const emptyState = scansContainer.querySelector('.text-center');
    if (emptyState) {
        emptyState.remove();
    }

    scansContainer.insertBefore(scanItem, scansContainer.firstChild);
}

function clearRecentScans() {
    if (confirm('Apakah Anda yakin ingin menghapus semua scan terbaru?')) {
        recentScans = [];
        document.getElementById('recentScans').innerHTML = `
            <div class="list-group-item text-center py-4">
                <i class="bi bi-info-circle text-muted mb-2"></i>
                <p class="text-muted mb-0 small">Belum ada scan terbaru</p>
            </div>
        `;
    }
}

// Initialize on page load
document.addEventListener('DOMContentLoaded', function() {
    // Auto-start scanning if possible
    setTimeout(() => {
        if (!isScanning) {
            startScanning();
        }
    }, 1000);
});

// Cleanup on page unload
window.addEventListener('beforeunload', function() {
    if (html5QrCode && isScanning) {
        html5QrCode.stop();
    }
});
</script>
@endpush
