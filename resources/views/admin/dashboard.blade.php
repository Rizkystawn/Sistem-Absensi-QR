@extends('layout')

@section('page-title', 'Dashboard Admin')

@section('sidebar')
<nav class="col-md-2 d-none d-md-block sidebar">
    <div class="position-sticky pt-3">
        <div class="text-center mb-4">
            <h4 class="text-white fw-bold">Absensi QR</h4>
            <small class="text-white-50">Admin Panel</small>
        </div>
        <ul class="nav flex-column">
            <li class="nav-item">
                <a class="nav-link active" href="{{ route('admin.dashboard') }}">
                    <i class="bi bi-house-door"></i> Dashboard
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="{{ route('absensi.rekap') }}">
                    <i class="bi bi-bar-chart"></i> Rekap Absensi
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="/karyawan">
                    <i class="bi bi-people"></i> Data Karyawan
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="{{ route('qr.generate', 1) }}">
                    <i class="bi bi-qr-code"></i> Generate QR
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="{{ route('qr.index') }}">
                    <i class="bi bi-camera"></i> Scan QR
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
<div class="row mb-4">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h2 class="mb-1">Dashboard Admin</h2>
                <p class="text-muted mb-0">Pantau aktivitas absensi karyawan</p>
            </div>
            <div class="d-flex gap-2">
                <button class="btn btn-primary" onclick="refreshData()">
                    <i class="bi bi-arrow-clockwise me-2"></i>Refresh
                </button>
                <a href="{{ route('qr.generate', 1) }}" class="btn btn-success">
                    <i class="bi bi-qr-code me-2"></i>Generate QR
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Statistics Cards -->
<div class="row mb-4">
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card stats-card">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-grow-1">
                        <h4 class="mb-1">{{ $totalKaryawan ?? 120 }}</h4>
                        <p class="mb-0 opacity-75">Total Karyawan</p>
                    </div>
                    <div class="text-end">
                        <i class="bi bi-people-fill fs-1 opacity-75"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card stats-card success">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-grow-1">
                        <h4 class="mb-1">{{ $hadirHariIni ?? 87 }}</h4>
                        <p class="mb-0 opacity-75">Hadir Hari Ini</p>
                    </div>
                    <div class="text-end">
                        <i class="bi bi-check-circle-fill fs-1 opacity-75"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card stats-card warning">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-grow-1">
                        <h4 class="mb-1">{{ $izin ?? 8 }}</h4>
                        <p class="mb-0 opacity-75">Izin</p>
                    </div>
                    <div class="text-end">
                        <i class="bi bi-calendar-x-fill fs-1 opacity-75"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card stats-card danger">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="mb-1">{{ $terlambat ?? 5 }}</h4>
                        <p class="mb-0 opacity-75">Terlambat</p>
                    </div>
                    <div class="text-end">
                        <i class="bi bi-clock-fill fs-1 opacity-75"></i>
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
                    <div class="col-md-3">
                        <a href="{{ route('qr.generate', 1) }}" class="btn btn-outline-primary w-100 h-100 d-flex flex-column align-items-center py-4">
                            <i class="bi bi-qr-code fs-2 mb-2"></i>
                            <span>Generate QR</span>
                        </a>
                    </div>
                    <div class="col-md-3">
                        <a href="{{ route('qr.index') }}" class="btn btn-outline-success w-100 h-100 d-flex flex-column align-items-center py-4">
                            <i class="bi bi-camera fs-2 mb-2"></i>
                            <span>Scan QR</span>
                        </a>
                    </div>
                    <div class="col-md-3">
                        <a href="{{ route('absensi.rekap') }}" class="btn btn-outline-info w-100 h-100 d-flex flex-column align-items-center py-4">
                            <i class="bi bi-bar-chart fs-2 mb-2"></i>
                            <span>Rekap Absensi</span>
                        </a>
                    </div>
                    <div class="col-md-3">
                        <a href="/karyawan" class="btn btn-outline-warning w-100 h-100 d-flex flex-column align-items-center py-4">
                            <i class="bi bi-people fs-2 mb-2"></i>
                            <span>Data Karyawan</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Recent Attendance -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><i class="bi bi-clock-history me-2"></i>Riwayat Absensi Terbaru</h5>
                <a href="{{ route('absensi.rekap') }}" class="btn btn-sm btn-outline-primary">
                    Lihat Semua
                </a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th><i class="bi bi-person me-1"></i>Nama</th>
                                <th><i class="bi bi-calendar me-1"></i>Tanggal</th>
                                <th><i class="bi bi-clock me-1"></i>Jam Masuk</th>
                                <th><i class="bi bi-flag me-1"></i>Status</th>
                                <th><i class="bi bi-gear me-1"></i>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentAbsensi ?? [] as $absensi)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="avatar avatar-sm me-3">
                                            <span class="avatar-initial rounded-circle bg-primary text-white">
                                                {{ substr($absensi->nama ?? 'N', 0, 1) }}
                                            </span>
                                        </div>
                                        {{ $absensi->nama ?? 'N/A' }}
                                    </div>
                                </td>
                                <td>{{ $absensi->waktu_hadir ? \Carbon\Carbon::parse($absensi->waktu_hadir)->format('d M Y') : 'N/A' }}</td>
                                <td>{{ $absensi->waktu_hadir ? \Carbon\Carbon::parse($absensi->waktu_hadir)->format('H:i') : 'N/A' }}</td>
                                <td>
                                    @if($absensi->status == 'Hadir')
                                        <span class="badge bg-success">Hadir</span>
                                    @elseif($absensi->status == 'Terlambat')
                                        <span class="badge bg-warning">Terlambat</span>
                                    @else
                                        <span class="badge bg-secondary">{{ $absensi->status }}</span>
                                    @endif
                                </td>
                                <td>
                                    <button class="btn btn-sm btn-outline-info" onclick="viewDetail({{ $absensi->id }})">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center py-4">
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
function refreshData() {
    location.reload();
}

function viewDetail(id) {
    // Implement view detail functionality
    alert('Detail absensi ID: ' + id);
}
</script>
@endpush
