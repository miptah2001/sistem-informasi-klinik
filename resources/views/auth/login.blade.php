@extends('layouts.guest')

@section('title', 'Login')

@section('content')
<div class="auth-wrapper">

    {{-- BACK TO HOME --}}
    <a href="{{ route('home') }}" class="back-home">
        <i class="bi bi-arrow-left"></i> Beranda
    </a>

    {{-- ═══════════ SISI KIRI: BRANDING ═══════════ --}}
    <div class="auth-left">
        <div class="branding">
            <div class="brand-logo">
                <span class="brand-logo-icon">
                    <i class="bi bi-heart-pulse-fill"></i>
                </span>
                {{ config('clinic.name', 'Klinik Sehat') }}
            </div>

            <h1>Selamat Datang<br>Kembali! </h1>

            <p>
                Masuk ke dashboard untuk mengelola klinik Anda.
                Kelola pasien, antrian, rekam medis, resep, dan pembayaran dalam satu sistem.
            </p>

            <div class="brand-features">
                <div class="feature-item">
                    <span class="feature-icon">
                        <i class="bi bi-speedometer2"></i>
                    </span>
                    <span>Dashboard analytics real-time</span>
                </div>
                <div class="feature-item">
                    <span class="feature-icon">
                        <i class="bi bi-clipboard2-pulse"></i>
                    </span>
                    <span>Manajemen antrian & rekam medis</span>
                </div>
                <div class="feature-item">
                    <span class="feature-icon">
                        <i class="bi bi-shield-check"></i>
                    </span>
                    <span>Aman & terpercaya</span>
                </div>
            </div>
        </div>
    </div>

    {{-- ═══════════ SISI KANAN: FORM ═══════════ --}}
    <div class="auth-right">
        <div class="login-card">

            {{-- HEADER --}}
            <div class="login-header">
                <h2>Masuk ke Akun</h2>
                <p>Silakan isi email dan password Anda</p>
            </div>

            {{-- ERROR ALERT --}}
            @if(session('status'))
                <div class="alert alert-success mb-3">
                    <i class="bi bi-check-circle me-1"></i> {{ session('status') }}
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger mb-3">
                    <i class="bi bi-exclamation-circle me-1"></i>
                    {{ $errors->first() }}
                </div>
            @endif

            {{-- FORM LOGIN --}}
            <form method="POST" action="{{ route('login') }}">
                @csrf

                {{-- EMAIL --}}
                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <div class="input-group-icon">
                        <i class="bi bi-envelope input-icon"></i>
                        <input type="email" 
                               id="email" 
                               name="email" 
                               class="form-control @error('email') is-invalid @enderror" 
                               value="{{ old('email') }}" 
                               placeholder="nama@email.com"
                               required autofocus autocomplete="username">
                    </div>
                </div>

                {{-- PASSWORD --}}
                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <div class="input-group-icon position-relative">
                        <i class="bi bi-lock input-icon"></i>
                        <input type="password" 
                               id="password" 
                               name="password" 
                               class="form-control @error('password') is-invalid @enderror" 
                               placeholder="Masukkan password"
                               required autocomplete="current-password">
                        <button type="button" class="toggle-password" id="togglePassword" title="Tampilkan password">
                            <i class="bi bi-eye" id="toggleIcon"></i>
                        </button>
                    </div>
                </div>

                {{-- REMEMBER ME --}}
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div class="form-check">
                        <input type="checkbox" 
                               id="remember_me" 
                               name="remember" 
                               class="form-check-input">
                        <label for="remember_me" class="form-check-label small text-muted">
                            Ingat saya
                        </label>
                    </div>
                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}" class="link-primary small">
                            Lupa password?
                        </a>
                    @endif
                </div>

                {{-- SUBMIT --}}
                <button type="submit" class="btn-login">
                    <i class="bi bi-box-arrow-in-right"></i>
                    Masuk
                </button>
            </form>

            {{-- DEMO ACCOUNTS --}}
            <div class="demo-box">
                <h6>
                    <i class="bi bi-info-circle me-1"></i> Akun Demo (klik untuk isi otomatis)
                </h6>
                <div class="demo-item" data-email="superadmin@klinik.com" data-password="password">
                    <span class="role-name">Superadmin</span>
                    <span class="credential">superadmin@klinik.com</span>
                    <i class="bi bi-clipboard copy-icon"></i>
                </div>
                <div class="demo-item" data-email="admin@klinik.com" data-password="password">
                    <span class="role-name">Admin</span>
                    <span class="credential">admin@klinik.com</span>
                    <i class="bi bi-clipboard copy-icon"></i>
                </div>
                <div class="demo-item" data-email="dokter@klinik.com" data-password="password">
                    <span class="role-name">Dokter</span>
                    <span class="credential">dokter2@klinik.com</span>
                    <i class="bi bi-clipboard copy-icon"></i>
                </div>
               
                <div class="demo-item" data-email="apoteker@klinik.com" data-password="password">
                    <span class="role-name">Apoteker</span>
                    <span class="credential">apoteker2@klinik.com</span>
                    <i class="bi bi-clipboard copy-icon"></i>
                </div>
                <div class="demo-item" data-email="kasir@klinik.com" data-password="password">
                    <span class="role-name">Kasir</span>
                    <span class="credential">kasir2@klinik.com</span>
                    <i class="bi bi-clipboard copy-icon"></i>
                </div>
            </div>

            {{-- FOOTER --}}
            <p class="text-center text-muted small mt-4 mb-0">
                &copy; {{ now()->year }} {{ config('clinic.name') }}. All rights reserved.
            </p>

        </div>
    </div>

</div>
@endsection

@push('scripts')
<script>
    // ═══════════ TOGGLE PASSWORD VISIBILITY ═══════════
    const togglePassword = document.getElementById('togglePassword');
    const passwordInput = document.getElementById('password');
    const toggleIcon = document.getElementById('toggleIcon');

    togglePassword.addEventListener('click', function() {
        const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
        passwordInput.setAttribute('type', type);
        
        if (type === 'text') {
            toggleIcon.classList.remove('bi-eye');
            toggleIcon.classList.add('bi-eye-slash');
        } else {
            toggleIcon.classList.remove('bi-eye-slash');
            toggleIcon.classList.add('bi-eye');
        }
    });

    // ═══════════ DEMO AUTO-FILL ═══════════
    document.querySelectorAll('.demo-item').forEach(item => {
        item.addEventListener('click', function() {
            const email = this.dataset.email;
            const password = this.dataset.password;

            document.getElementById('email').value = email;
            document.getElementById('password').value = password;

            // Feedback visual
            const originalBg = this.style.background;
            this.style.background = 'rgba(14, 165, 233, 0.2)';
            setTimeout(() => {
                this.style.background = originalBg;
            }, 400);

            // Toast notif
            const toast = document.createElement('div');
            toast.style.cssText = `
                position: fixed;
                top: 24px;
                right: 24px;
                background: #10b981;
                color: white;
                padding: 12px 20px;
                border-radius: 10px;
                font-size: 0.875rem;
                font-weight: 500;
                box-shadow: 0 4px 14px rgba(16, 185, 129, 0.35);
                z-index: 9999;
                animation: slideIn 0.3s ease;
            `;
            toast.innerHTML = '<i class="bi bi-check-circle-fill me-1"></i> Login sebagai ' + email.split('@')[0];
            document.body.appendChild(toast);

            setTimeout(() => {
                toast.style.animation = 'slideOut 0.3s ease';
                setTimeout(() => toast.remove(), 300);
            }, 2000);
        });
    });

    // ═══════════ ANIMASI TOAST ═══════════
    const style = document.createElement('style');
    style.textContent = `
        @keyframes slideIn {
            from { transform: translateX(400px); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }
        @keyframes slideOut {
            from { transform: translateX(0); opacity: 1; }
            to { transform: translateX(400px); opacity: 0; }
        }
    `;
    document.head.appendChild(style);
</script>
@endpush