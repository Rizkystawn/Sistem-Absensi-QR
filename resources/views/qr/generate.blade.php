@extends('layout')

@section('page-title', 'Generate QR Code')

@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
<li class="breadcrumb-item active">Generate QR</li>
@endsection

@section('content')
<div class="row">
    <div class="col-12">
        <div class="text-center mb-5">
            <h2 class="mb-3">Generate QR Code Absensi</h2>
            <p class="text-muted">Buat kode QR unik untuk absensi karyawan</p>
        </div>
    </div>
</div>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-qr-code me-2"></i>QR Code Generated</h5>
            </div>
            <div class="card-body text-center p-5">
                <!-- QR Code Display -->
                <div class="qr-display mb-4">
                    <div class="qr-box p-4 bg-white rounded-3 shadow-sm d-inline-block">
                        {!! $qr !!}
                    </div>
                </div>

                <!-- QR Information -->
                <div class="qr-info mb-4">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="info-card p-3 bg-light rounded-3 mb-3">
                                <h6 class="text-muted mb-2"><i class="bi bi-hash me-1"></i>ID Karyawan</h6>
                                <h4 class="text-primary mb-0">{{ $id }}</h4>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="info-card p-3 bg-light rounded-3 mb-3">
                                <h6 class="text-muted mb-2"><i class="bi bi-link me-1"></i>Data QR</h6>
                                <code class="text-break">{{ $data }}</code>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="action-buttons">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <a href="data:image/png;base64,{{ $qrBase64 }}" download="qr_{{ $id }}.png" class="btn btn-success w-100">
                                <i class="bi bi-download me-2"></i>Download QR Code
                            </a>
                        </div>
                        <div class="col-md-6">
                            <button onclick="printQR()" class="btn btn-outline-primary w-100">
                                <i class="bi bi-printer me-2"></i>Print QR Code
                            </button>
                        </div>
                    </div>

                    <hr class="my-4">

                    <div class="row g-3">
                        <div class="col-md-6">
                            <a href="{{ route('qr.generate', $id) }}" class="btn btn-outline-secondary w-100">
                                <i class="bi bi-arrow-clockwise me-2"></i>Generate Ulang
                            </a>
                        </div>
                        <div class="col-md-6">
                            <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-dark w-100">
                                <i class="bi bi-house-door me-2"></i>Kembali ke Dashboard
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Usage Instructions -->
        <div class="card mt-4">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-info-circle me-2"></i>Cara Penggunaan</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4 text-center mb-3">
                        <div class="step-icon mb-3">
                            <i class="bi bi-qr-code-scan fs-1 text-primary"></i>
                        </div>
                        <h6>1. Download QR</h6>
                        <p class="text-muted small">Unduh kode QR yang telah di-generate</p>
                    </div>
                    <div class="col-md-4 text-center mb-3">
                        <div class="step-icon mb-3">
                            <i class="bi bi-share fs-1 text-success"></i>
                        </div>
                        <h6>2. Bagikan ke Karyawan</h6>
                        <p class="text-muted small">Kirim QR code ke karyawan yang bersangkutan</p>
                    </div>
                    <div class="col-md-4 text-center mb-3">
                        <div class="step-icon mb-3">
                            <i class="bi bi-camera fs-1 text-warning"></i>
                        </div>
                        <h6>3. Scan untuk Absensi</h6>
                        <p class="text-muted small">Karyawan scan QR untuk melakukan absensi</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function printQR() {
    const printWindow = window.open('', '_blank');
    const qrContent = `
        <!DOCTYPE html>
        <html>
        <head>
            <title>Print QR Code - ID: {{ $id }}</title>
            <style>
                body { text-align: center; font-family: Arial, sans-serif; padding: 20px; }
                .qr-container { margin: 20px auto; }
                .info { margin-top: 20px; }
            </style>
        </head>
        <body>
            <h2>QR Code Absensi</h2>
            <div class="qr-container">
                {!! $qr !!}
            </div>
            <div class="info">
                <p><strong>ID Karyawan:</strong> {{ $id }}</p>
                <p><strong>Data QR:</strong> {{ $data }}</p>
                <p><small>Dicetak pada: ${new Date().toLocaleString()}</small></p>
            </div>
        </body>
        </html>
    `;
    printWindow.document.write(qrContent);
    printWindow.document.close();
    printWindow.print();
}

// Copy QR data to clipboard
function copyQRData() {
    navigator.clipboard.writeText('{{ $data }}').then(function() {
        // Show success message
        const toast = document.createElement('div');
        toast.className = 'alert alert-success alert-dismissible fade show position-fixed';
        toast.style.cssText = 'top: 20px; right: 20px; z-index: 9999; min-width: 300px;';
        toast.innerHTML = `
            <i class="bi bi-check-circle me-2"></i>Data QR berhasil disalin!
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        `;
        document.body.appendChild(toast);

        // Auto remove after 3 seconds
        setTimeout(() => {
            toast.remove();
        }, 3000);
    });
}
</script>
@endpush
