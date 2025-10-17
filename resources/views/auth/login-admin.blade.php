@extends('layout')

@section('page-title', 'Login Admin')

@section('content')
<div class="container-fluid">
    <div class="row min-vh-100">
        <!-- Left Side - Branding -->
        <div class="col-lg-6 d-none d-lg-flex align-items-center justify-content-center bg-primary text-white">
            <div class="text-center p-5">
                <div class="mb-4">
                    <i class="bi bi-shield-check fs-1 mb-3"></i>
                    <h1 class="display-4 fw-bold mb-3">Sistem Absensi QR</h1>
                    <p class="lead mb-4">Panel Administrator</p>
                </div>

                <div class="row g-4">
                    <div class="col-6">
                        <div class="feature-card">
                            <i class="bi bi-bar-chart-line fs-2 mb-2"></i>
                            <h6>Dashboard Analytics</h6>
                            <small>Pantau performa absensi real-time</small>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="feature-card">
                            <i class="bi bi-people fs-2 mb-2"></i>
                            <h6>Manajemen Karyawan</h6>
                            <small>Kelola data karyawan dengan mudah</small>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="feature-card">
                            <i class="bi bi-qr-code fs-2 mb-2"></i>
                            <h6>Generate QR Code</h6>
                            <small>Buat kode QR untuk absensi</small>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="feature-card">
                            <i class="bi bi-file-earmark-text fs-2 mb-2"></i>
                            <h6>Laporan Lengkap</h6>
                            <small>Export data absensi ke Excel</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Side - Login Form -->
        <div class="col-lg-6 d-flex align-items-center justify-content-center p-4">
            <div class="w-100" style="max-width: 400px;">
                <!-- Mobile Logo -->
                <div class="text-center d-lg-none mb-4">
                    <i class="bi bi-shield-check fs-1 text-primary mb-3"></i>
                    <h2 class="fw-bold text-primary">Login Admin</h2>
                </div>

                <!-- Login Card -->
                <div class="card border-0 shadow-lg">
                    <div class="card-body p-5">
                        <div class="text-center mb-4">
                            <h3 class="fw-bold text-dark mb-2">Selamat Datang</h3>
                            <p class="text-muted">Masuk ke panel administrator</p>
                        </div>

                        <form method="POST" action="{{ route('auth.login.admin') }}" class="user-form">
                            @csrf

                            <!-- Username Field -->
                            <div class="mb-3">
                                <label for="username" class="form-label fw-semibold">
                                    <i class="bi bi-person me-2"></i>Username
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0">
                                        <i class="bi bi-person-fill text-muted"></i>
                                    </span>
                                    <input type="text"
                                           class="form-control border-start-0 ps-0 @error('username') is-invalid @enderror"
                                           id="username"
                                           name="username"
                                           value="{{ old('username') }}"
                                           placeholder="Masukkan username"
                                           required
                                           autofocus>
                                    @error('username')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Password Field -->
                            <div class="mb-4">
                                <label for="password" class="form-label fw-semibold">
                                    <i class="bi bi-lock me-2"></i>Password
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0">
                                        <i class="bi bi-lock-fill text-muted"></i>
                                    </span>
                                    <input type="password"
                                           class="form-control border-start-0 ps-0 @error('password') is-invalid @enderror"
                                           id="password"
                                           name="password"
                                           placeholder="Masukkan password"
                                           required>
                                    @error('password')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Remember Me -->
                            <div class="mb-4">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="remember" name="remember">
                                    <label class="form-check-label text-muted" for="remember">
                                        Ingat saya
                                    </label>
                                </div>
                            </div>

                            <!-- Submit Button -->
                            <button type="submit" class="btn btn-primary w-100 py-3 mb-3 fw-semibold">
                                <i class="bi bi-box-arrow-in-right me-2"></i>Masuk ke Dashboard
                            </button>
                        </form>

                        <!-- Error Message -->
                        @if(session('error'))
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <i class="bi bi-exclamation-triangle-fill me-2"></i>
                                {{ session('error') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        @endif

                        <!-- Links -->
                        <div class="text-center mt-4">
                            <p class="text-muted mb-2">Atau masuk sebagai</p>
                            <a href="{{ route('auth.login.karyawan.page') }}" class="btn btn-outline-success w-100">
                                <i class="bi bi-person me-2"></i>Login Karyawan
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Footer -->
                <div class="text-center mt-4">
                    <small class="text-muted">
                        &copy; 2024 Sistem Absensi QR. All rights reserved.
                    </small>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Add loading state to form submission
    const form = document.querySelector('.user-form');
    const submitBtn = form.querySelector('button[type="submit"]');

    form.addEventListener('submit', function() {
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Masuk...';
    });

    // Password visibility toggle (optional enhancement)
    const passwordInput = document.getElementById('password');
    const passwordLabel = passwordInput.previousElementSibling;

    // Add show/hide password functionality
    passwordLabel.style.cursor = 'pointer';
    passwordLabel.addEventListener('click', function() {
        if (passwordInput.type === 'password') {
            passwordInput.type = 'text';
            passwordLabel.innerHTML = '<i class="bi bi-unlock me-2"></i>Password';
        } else {
            passwordInput.type = 'password';
            passwordLabel.innerHTML = '<i class="bi bi-lock me-2"></i>Password';
        }
    });
});
</script>
@endpush
