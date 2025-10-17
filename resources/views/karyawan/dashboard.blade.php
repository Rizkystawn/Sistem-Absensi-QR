@extends('layout')

@section('page-title', 'Dashboard Karyawan')

@section('sidebar')
<nav class="col-md-2 d-none d-md-block sidebar">
    <div class="position-sticky pt-3">
        <div class="text-center mb-4">
            <h4 class="text-white fw-bold">Absensi QR</h4>
            <small class="text-white-50">Karyawan Panel</small>
        </div>
        <ul class="nav flex-column">
            <li class="nav-item">
                <a class="nav-link active" href="{{ route('karyawan.dashboard') }}">
                    <i class="bi bi-house-door"></i> Dashboard
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="{{ route('absen.scan.page') }}">
                    <i class="bi bi-camera"></i> Scan QR
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="/karyawan/profile">
                    <i class="bi bi-person"></i> Profile
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="/karyawan/history">
                    <i class="bi bi-clock-history"></i> Riwayat Absensi
                </a>
            </li>
            <li class="nav-item mt-auto">
                <form action="{{ route('logout') }}" method="POST" style="display: inline;">
                    @csrf
                    <button type="submit" class="btn btn-outline-light w-100 mt-3">
                        <i class="bi bi-box-arrow-right me-2"></i>Keluar
                    </button>
                </form>
            </li>
        </ul>
    </div>
</nav>
@endsection

@section('breadcrumb')
<li class="breadcrumb-item active">Dashboard</li>
@endsection

@section('content')
<div class="row">
    <div class="col-12">
        <div class="text-center mb-5">
            <div class="hero-section">
                <h1 class="display-4 fw-bold text-primary mb-3">
                    <i class="bi bi-person-circle me-3"></i>
                    Selamat Datang, {{ Auth::user()->name ?? 'Karyawan' }}!
                </h1>
                <p class="lead text-muted">Sistem Absensi QR Code Modern</p>
            </div>
        </div>
    </div>
</div>

<!-- Profile Card -->
<div class="row mb-4">
    <div class="col-lg-8 mx-auto">
        <div class="card profile-card">
            <div class="card-body text-center p-5">
                <div class="avatar avatar-xl mx-auto mb-4">
                    <span class="avatar-initial rounded-circle bg-primary text-white fs-1">
                        {{ substr(Auth::user()->name ?? 'K', 0, 1) }}
                    </span>
                </div>
                <h3 class="card-title mb-1">{{ Auth::user()->name ?? 'Nama Karyawan' }}</h3>
                <p class="text-muted mb-2">ID: {{ Auth::user()->id ?? 'KRY001' }}</p>
                <p class="text-muted mb-4">Bagian: {{ Auth::user()->department ?? 'IT Support' }}</p>

                <div class="row text-center">
                    <div class="col-4">
                        <div class="stats-item">
                            <h4 class="text-primary mb-1">{{ $totalHadir ?? 25 }}</h4>
                            <small class="text-muted">Total Hadir</small>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="stats-item">
                            <h4 class="text-warning mb-1">{{ $totalTerlambat ?? 2 }}</h4>
                            <small class="text-muted">Terlambat</small>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="stats-item">
                            <h4 class="text-info mb-1">{{ $totalIzin ?? 1 }}</h4>
                            <small class="text-muted">Izin</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-lightning-charge me-2"></i>Aksi Cepat</h5>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <a href="{{ route('absen.scan.page') }}" class="btn btn-success w-100 h-100 d-flex align-items-center justify-content-center py-4">
                            <div class="text-center">
                                <i class="bi bi-camera fs-1 mb-2"></i>
                                <h5 class="mb-1">Scan QR Kehadiran</h5>
                                <small>Lakukan absensi dengan scan QR code</small>
                            </div>
                        </a>
                    </div>
                    <div class="col-md-6">
                        <a href="/karyawan/history" class="btn btn-primary w-100 h-100 d-flex align-items-center justify-content-center py-4">
                            <div class="text-center">
                                <i class="bi bi-clock-history fs-1 mb-2"></i>
                                <h5 class="mb-1">Riwayat Absensi</h5>
                                <small>Lihat history kehadiran Anda</small>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Today's Status -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-calendar-check me-2"></i>Status Hari Ini</h5>
            </div>
            <div class="card-body">
                @if($todayAttendance)
                    <div class="alert alert-success" role="alert">
                        <i class="bi bi-check-circle-fill me-2"></i>
                        <strong>Anda sudah absen hari ini!</strong>
                        <br>
                        <small class="text-muted">
                            Waktu absen: {{ \Carbon\Carbon::parse($todayAttendance->waktu_hadir)->format('H:i:s d M Y') }}
                        </small>
                    </div>
                @else
                    <div class="alert alert-warning" role="alert">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i>
                        <strong>Anda belum absen hari ini.</strong>
                        <br>
                        <small class="text-muted">Silakan lakukan scan QR untuk absensi</small>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Recent Activity -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><i class="bi bi-activity me-2"></i>Aktivitas Terbaru</h5>
                <a href="/karyawan/history" class="btn btn-sm btn-outline-primary">
                    Lihat Semua
                </a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th><i class="bi bi-calendar me-1"></i>Tanggal</th>
                                <th><i class="bi bi-clock me-1"></i>Jam Masuk</th>
                                <th><i class="bi bi-flag me-1"></i>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentAttendance ?? [] as $attendance)
                            <tr>
                                <td>{{ \Carbon\Carbon::parse($attendance->waktu_hadir)->format('d M Y') }}</td>
                                <td>{{ \Carbon\Carbon::parse($attendance->waktu_hadir)->format('H:i') }}</td>
                                <td>
                                    @if($attendance->status == 'Hadir')
                                        <span class="badge bg-success">Hadir</span>
                                    @elseif($attendance->status == 'Terlambat')
                                        <span class="badge bg-warning">Terlambat</span>
                                    @else
                                        <span class="badge bg-secondary">{{ $attendance->status }}</span>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="3" class="text-center py-4">
                                    <i class="bi bi-info-circle fs-1 text-muted mb-2"></i>
                                    <p class="text-muted mb-0">Belum ada data absensi</p>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Add some interactive effects
    const actionButtons = document.querySelectorAll('.btn-success, .btn-primary');
    actionButtons.forEach(button => {
        button.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-2px)';
        });
        button.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0)';
        });
    });
});
</script>
@endpush
