@extends('layout')

@section('page-title', 'Rekap Absensi')

@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
<li class="breadcrumb-item active">Rekap Absensi</li>
@endsection

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h2 class="mb-1">Rekap Absensi</h2>
                <p class="text-muted mb-0">Data lengkap absensi karyawan</p>
            </div>
            <div class="d-flex gap-2">
                <button class="btn btn-outline-primary" onclick="exportData()">
                    <i class="bi bi-download me-2"></i>Export Excel
                </button>
                <button class="btn btn-outline-success" onclick="printData()">
                    <i class="bi bi-printer me-2"></i>Print
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Filter Section -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-funnel me-2"></i>Filter Data</h5>
            </div>
            <div class="card-body">
                <form class="row g-3" id="filterForm">
                    <div class="col-md-3">
                        <label class="form-label">Tanggal Mulai</label>
                        <input type="date" class="form-control" id="startDate" name="start_date">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Tanggal Akhir</label>
                        <input type="date" class="form-control" id="endDate" name="end_date">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Status</label>
                        <select class="form-select" id="statusFilter" name="status">
                            <option value="">Semua Status</option>
                            <option value="Hadir">Hadir</option>
                            <option value="Terlambat">Terlambat</option>
                            <option value="Izin">Izin</option>
                            <option value="Sakit">Sakit</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">&nbsp;</label>
                        <div class="d-grid">
                            <button type="button" class="btn btn-primary" onclick="applyFilter()">
                                <i class="bi bi-search me-2"></i>Filter
                            </button>
                        </div>
                    </div>
                </form>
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
                        <h4 class="mb-1">{{ $totalRecords ?? count($absensi) }}</h4>
                        <p class="mb-0 opacity-75">Total Record</p>
                    </div>
                    <div class="text-end">
                        <i class="bi bi-file-earmark-text-fill fs-1 opacity-75"></i>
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
                        <h4 class="mb-1">{{ $totalHadir ?? 0 }}</h4>
                        <p class="mb-0 opacity-75">Total Hadir</p>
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
                        <h4 class="mb-1">{{ $totalTerlambat ?? 0 }}</h4>
                        <p class="mb-0 opacity-75">Terlambat</p>
                    </div>
                    <div class="text-end">
                        <i class="bi bi-clock-fill fs-1 opacity-75"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card stats-card danger">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-grow-1">
                        <h4 class="mb-1">{{ $totalIzin ?? 0 }}</h4>
                        <p class="mb-0 opacity-75">Izin/Sakit</p>
                    </div>
                    <div class="text-end">
                        <i class="bi bi-calendar-x-fill fs-1 opacity-75"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Data Table -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><i class="bi bi-table me-2"></i>Data Absensi</h5>
                <div class="input-group" style="width: 300px;">
                    <input type="text" class="form-control" id="searchInput" placeholder="Cari nama karyawan...">
                    <button class="btn btn-outline-secondary" type="button">
                        <i class="bi bi-search"></i>
                    </button>
                </div>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0" id="absensiTable">
                        <thead>
                            <tr>
                                <th><i class="bi bi-hash me-1"></i>ID</th>
                                <th><i class="bi bi-person me-1"></i>Nama</th>
                                <th><i class="bi bi-qr-code me-1"></i>Kode QR</th>
                                <th><i class="bi bi-calendar me-1"></i>Tanggal</th>
                                <th><i class="bi bi-clock me-1"></i>Jam Masuk</th>
                                <th><i class="bi bi-flag me-1"></i>Status</th>
                                <th><i class="bi bi-gear me-1"></i>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($absensi as $index => $item)
                            <tr>
                                <td>{{ $item->id }}</td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="avatar avatar-sm me-3">
                                            <span class="avatar-initial rounded-circle bg-primary text-white">
                                                {{ substr($item->nama ?? 'N', 0, 1) }}
                                            </span>
                                        </div>
                                        {{ $item->nama ?? 'N/A' }}
                                    </div>
                                </td>
                                <td>
                                    <code class="text-muted">{{ $item->kode_qr ?? 'N/A' }}</code>
                                </td>
                                <td>{{ $item->waktu_hadir ? \Carbon\Carbon::parse($item->waktu_hadir)->format('d M Y') : 'N/A' }}</td>
                                <td>{{ $item->waktu_hadir ? \Carbon\Carbon::parse($item->waktu_hadir)->format('H:i:s') : 'N/A' }}</td>
                                <td>
                                    @if($item->status == 'Hadir')
                                        <span class="badge bg-success">Hadir</span>
                                    @elseif($item->status == 'Terlambat')
                                        <span class="badge bg-warning text-dark">Terlambat</span>
                                    @elseif($item->status == 'Izin')
                                        <span class="badge bg-info">Izin</span>
                                    @elseif($item->status == 'Sakit')
                                        <span class="badge bg-danger">Sakit</span>
                                    @else
                                        <span class="badge bg-secondary">{{ $item->status ?? 'N/A' }}</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <button class="btn btn-sm btn-outline-info" onclick="viewDetail({{ $item->id }})" title="Lihat Detail">
                                            <i class="bi bi-eye"></i>
                                        </button>
                                        <button class="btn btn-sm btn-outline-warning" onclick="editRecord({{ $item->id }})" title="Edit">
                                            <i class="bi bi-pencil"></i>
                                        </button>
                                        <button class="btn btn-sm btn-outline-danger" onclick="deleteRecord({{ $item->id }})" title="Hapus">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="text-center py-5">
                                    <i class="bi bi-info-circle fs-1 text-muted mb-3"></i>
                                    <h5 class="text-muted">Belum ada data absensi</h5>
                                    <p class="text-muted mb-0">Data absensi akan muncul setelah karyawan melakukan scan QR</p>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="card-footer">
                <div class="d-flex justify-content-between align-items-center">
                    <div class="text-muted">
                        Menampilkan {{ count($absensi) }} dari {{ $totalRecords ?? count($absensi) }} data
                    </div>
                    <nav aria-label="Page navigation">
                        <ul class="pagination pagination-sm mb-0">
                            <li class="page-item disabled">
                                <a class="page-link" href="#" tabindex="-1">Previous</a>
                            </li>
                            <li class="page-item active"><a class="page-link" href="#">1</a></li>
                            <li class="page-item">
                                <a class="page-link" href="#">Next</a>
                            </li>
                        </ul>
                    </nav>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function applyFilter() {
    const startDate = document.getElementById('startDate').value;
    const endDate = document.getElementById('endDate').value;
    const status = document.getElementById('statusFilter').value;

    // Implement filter logic here
    console.log('Filtering:', { startDate, endDate, status });
    // You can add AJAX call to filter data
}

function exportData() {
    // Implement export functionality
    alert('Export functionality will be implemented');
}

function printData() {
    window.print();
}

function viewDetail(id) {
    // Implement view detail
    alert('View detail for ID: ' + id);
}

function editRecord(id) {
    // Implement edit functionality
    alert('Edit record ID: ' + id);
}

function deleteRecord(id) {
    if (confirm('Apakah Anda yakin ingin menghapus data ini?')) {
        // Implement delete functionality
        alert('Delete record ID: ' + id);
    }
}

// Search functionality
document.getElementById('searchInput').addEventListener('keyup', function() {
    const searchTerm = this.value.toLowerCase();
    const table = document.getElementById('absensiTable');
    const rows = table.getElementsByTagName('tbody')[0].getElementsByTagName('tr');

    for (let i = 0; i < rows.length; i++) {
        const nameCell = rows[i].getElementsByTagName('td')[1];
        if (nameCell) {
            const name = nameCell.textContent || nameCell.innerText;
            if (name.toLowerCase().indexOf(searchTerm) > -1) {
                rows[i].style.display = '';
            } else {
                rows[i].style.display = 'none';
            }
        }
    }
});
</script>
@endpush
