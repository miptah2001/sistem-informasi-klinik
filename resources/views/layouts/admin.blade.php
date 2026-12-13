<!DOCTYPE html>
<html lang="id" data-bs-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') — {{ config('clinic.name') }}</title>

    {{-- Bootstrap 5.3 --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    {{-- DataTables --}}
    <link href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    {{-- Select2 --}}
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet">
    {{-- Flatpickr --}}
    <link href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css" rel="stylesheet">
    {{-- SweetAlert2 --}}
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">

    <style>
                :root {
            --sidebar-width: 260px;
            
            /* Warna Tosca Theme */
            --primary: #00BFA6; 
            --primary-dark: #0E9B8E;
            --sidebar-text: #ffffff;
            --sidebar-bg-hover: rgba(255, 255, 255, 0.15);
            
            --topbar-height: 64px;
            --content-bg: #f1f5f9;
            --transition: all .25s cubic-bezier(.4, 0, .2, 1);
        }

        /* --- SIDEBAR UTAMA --- */
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            height: 100vh;
            width: var(--sidebar-width);
            /* PASTIKAN MENGGUNAKAN GRADIENT INI */
            background: linear-gradient(180deg, #00BFA6 0%, #0E9B8E 100%) !important;
            color: var(--sidebar-text) !important;
            z-index: 1040;
            display: flex;
            flex-direction: column;
            transition: transform var(--transition);
            box-shadow: 4px 0 24px rgba(0, 0, 0, .08);
        }

        /* --- HEADER SIDEBAR (Logo) --- */
        .sidebar-header {
            padding: 1.25rem 1.5rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            display: flex;
            align-items: center;
            gap: .75rem;
            min-height: var(--topbar-height);
            flex-shrink: 0;
        }

        .sidebar-brand-icon {
            width: 40px; height: 40px;
            background: #ffffff !important; /* Kotak Putih */
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            color: var(--primary) !important; /* Icon Tosca */
            font-size: 1.25rem;
            box-shadow: 0 4px 14px rgba(0, 0, 0, 0.1);
        }

        .sidebar-brand-text {
            color: #ffffff !important;
            font-weight: 700;
            font-size: 1rem;
            line-height: 1.2;
        }

        .sidebar-brand-sub {
            font-size: .7rem;
            color: rgba(255, 255, 255, 0.8) !important;
            font-weight: 500;
        }

        /* --- BODY MENU --- */
        .sidebar-body {
            flex: 1;
            overflow-y: auto;
            padding: .75rem;
        }

        .sidebar-section-title {
            font-size: .65rem;
            text-transform: uppercase;
            letter-spacing: .08em;
            color: rgba(255, 255, 255, 0.6) !important; /* Teks agak transparan */
            font-weight: 700;
            padding: 1rem .75rem .5rem;
        }

        .sidebar-link {
            display: flex;
            align-items: center;
            gap: .75rem;
            padding: .625rem .875rem;
            color: #ffffff !important; /* TEKS PUTIH */
            text-decoration: none;
            border-radius: .5rem;
            font-weight: 500;
            font-size: .875rem;
            margin-bottom: .125rem;
            transition: var(--transition);
            position: relative;
            opacity: 0.85;
        }

        .sidebar-link i {
            font-size: 1.1rem;
            width: 20px;
            text-align: center;
        }

        .sidebar-link:hover {
            background: var(--sidebar-bg-hover) !important;
            color: #ffffff !important;
            opacity: 1;
        }

        .sidebar-link.active {
            background: rgba(255, 255, 255, 0.2) !important;
            color: #ffffff !important;
            border-left: 4px solid #ffffff;
            border-radius: 0 8px 8px 0;
            opacity: 1;
            box-shadow: none;
        }

        /* --- FOOTER SIDEBAR (Profil User) --- */
        .sidebar-footer {
            padding: .75rem;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            flex-shrink: 0;
        }

        .sidebar-user {
            display: flex;
            align-items: center;
            gap: .75rem;
            padding: .625rem;
            border-radius: .5rem;
            background: rgba(0, 0, 0, 0.15) !important; /* Latar gelap transparan */
            color: #ffffff;
        }

        .sidebar-user-info { line-height: 1.2; min-width: 0; }
        .sidebar-user-name {
            color: #ffffff !important;
            font-weight: 600;
            font-size: .8rem;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .sidebar-user-role {
            font-size: .7rem;
            color: rgba(255, 255, 255, 0.7) !important;
            text-transform: capitalize;
        }
        
        /* Tombol Logout */
        .sidebar-footer .text-danger {
            color: #ffb3b3 !important; /* Merah muda terang */
        }

        /* ============ MAIN ============ */
        .main-wrapper {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
            transition: margin-left var(--transition);
        }

        .topbar {
            height: var(--topbar-height);
            background: white;
            border-bottom: 1px solid #e2e8f0;
            padding: 0 1.5rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 1030;
        }

        [data-bs-theme="dark"] .topbar {
            background: #1e293b;
            border-color: #334155;
        }

        .topbar-title {
            font-weight: 700;
            font-size: 1.05rem;
            margin: 0;
            color: #0f172a;
        }

        [data-bs-theme="dark"] .topbar-title { color: #f1f5f9; }

        .topbar-icon-btn {
            width: 38px; height: 38px;
            border-radius: .5rem;
            border: 1px solid #e2e8f0;
            background: white;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: #64748b;
            transition: var(--transition);
        }

        .topbar-icon-btn:hover {
            background: #f1f5f9;
            color: #0f172a;
        }

        [data-bs-theme="dark"] .topbar-icon-btn {
            background: #334155;
            border-color: #475569;
            color: #cbd5e1;
        }

        .content-wrapper { padding: 1.5rem; }

        /* ============ BREADCRUMB ============ */
        .breadcrumb {
            background: transparent;
            padding: 0;
            font-size: .8rem;
            margin-bottom: .75rem;
        }
        .breadcrumb-item + .breadcrumb-item::before {
            content: "›";
            color: #94a3b8;
            font-weight: 600;
        }
        .breadcrumb-item a {
            color: #64748b;
            text-decoration: none;
        }
        .breadcrumb-item a:hover { color: var(--primary); }
        .breadcrumb-item.active { color: #0f172a; font-weight: 600; }

        /* ============ CARD ============ */
        .card {
            border: none;
            box-shadow: 0 1px 3px rgba(0, 0, 0, .04), 0 1px 2px rgba(0, 0, 0, .02);
            border-radius: .75rem;
            transition: var(--transition);
        }
        .card:hover { box-shadow: 0 4px 12px rgba(0, 0, 0, .06); }

        /* ============ STAT CARD ============ */
        .stat-card {
            padding: 1.25rem;
            border-radius: .875rem;
            color: white;
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            position: relative;
            overflow: hidden;
            min-height: 110px;
        }

        .stat-card::before {
            content: '';
            position: absolute;
            top: -50%; right: -50%;
            width: 200%; height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,.15), transparent 70%);
            pointer-events: none;
        }

        .stat-card-label {
            font-size: .75rem;
            opacity: .85;
            margin-bottom: .25rem;
            font-weight: 500;
        }

        .stat-card-value {
            font-size: 1.65rem;
            font-weight: 700;
            line-height: 1.2;
        }

        .stat-card-icon {
            width: 48px; height: 48px;
            border-radius: .625rem;
            background: rgba(255, 255, 255, .18);
            display: flex; align-items: center; justify-content: center;
            font-size: 1.35rem;
            flex-shrink: 0;
        }

        /* ============ OVERLAY MOBILE ============ */
        .sidebar-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, .5);
            z-index: 1035;
            backdrop-filter: blur(2px);
        }

        /* ============ RESPONSIVE ============ */
        @media (max-width: 991.98px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.show { transform: translateX(0); }
            .main-wrapper { margin-left: 0; }
            .sidebar-overlay.show { display: block; }
            .content-wrapper { padding: 1rem; }
        }
        /* ========================================== */
/* PERBAIKAN SIDEBAR TOSCA                    */
/* ========================================== */

/* 1. Pastikan teks menu berwarna putih terang */
.sidebar-link {
    color: #ffffff !important;
    opacity: 0.85; /* Sedikit transparan saat tidak aktif */
}

/* 2. Saat di-hover, teks jadi 100% putih */
.sidebar-link:hover {
    color: #ffffff !important;
    opacity: 1;
    background-color: rgba(255, 255, 255, 0.1) !important;
}

/* 3. Menu yang sedang aktif (diklik) */
.sidebar-link.active {
    color: #ffffff !important;
    opacity: 1;
    background-color: rgba(255, 255, 255, 0.2) !important;
    border-left: 4px solid #ffffff;
}

/* 4. Warna Judul Kategori (FARMASI, KONTEN, SISTEM) */
.sidebar-section-title {
    color: rgba(255, 255, 255, 0.6) !important;
}

/* 5. Perbaiki Logo dan Teks Klinik di atas */
.sidebar-brand-icon {
    background: #ffffff !important;
    color: var(--primary) !important;
}
.sidebar-brand-text {
    color: #ffffff !important;
}
.sidebar-brand-sub {
    color: rgba(255, 255, 255, 0.8) !important;
}

/* 6. Perbaiki Kotak User di pojok kiri bawah */
.sidebar-user {
    background: rgba(0, 0, 0, 0.15) !important; /* Background agak gelap */
    border: 1px solid rgba(255, 255, 255, 0.2);
}
.sidebar-user-name {
    color: #ffffff !important;
}
.sidebar-user-role {
    color: rgba(255, 255, 255, 0.7) !important;
}

/* 7. Tombol Logout di pojok kanan bawah */
.sidebar-footer .text-danger {
    color: #ffb3b3 !important; /* Warna merah muda terang agar terlihat di bg hijau */
}

        /* ========================================== */
        /* MODERN UI & ANIMASI DASHBOARD              */
        /* ========================================== */

        /* 1. Efek Card Modern (Soft Shadow & Hover) */
        .card {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            border: 1px solid rgba(0,0,0,0.03) !important;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.03) !important;
        }
        .card:hover {
            transform: translateY(-5px); /* Efek terangkat */
            box-shadow: 0 10px 30px rgba(0, 191, 166, 0.1) !important; /* Bayangan tosca */
        }

        /* 2. Efek Animasi untuk Stat Cards (Kotak di atas) */
        .stat-card {
            transition: all 0.4s ease;
            cursor: default;
        }
        .stat-card:hover {
            transform: scale(1.03) translateY(-5px);
            box-shadow: 0 15px 35px rgba(0,0,0,0.1) !important;
            z-index: 10;
        }

        /* 3. Animasi Fade-In saat halaman dibuka */
        @keyframes fadeInUpModern {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        /* Terapkan animasi ke row/card */
        .row.g-3 > div {
            animation: fadeInUpModern 0.6s ease-out forwards;
        }
        
        /* Kasih delay bergantian biar munculnya satu-satu */
        .row.g-3 > div:nth-child(1) { animation-delay: 0.1s; }
        .row.g-3 > div:nth-child(2) { animation-delay: 0.2s; }
        .row.g-3 > div:nth-child(3) { animation-delay: 0.3s; }
        .row.g-3 > div:nth-child(4) { animation-delay: 0.4s; }
        
    </style>

    @stack('styles')
</head>
<body>

{{-- ============ SIDEBAR ============ --}}
@include('layouts.partials.sidebar')

{{-- ============ OVERLAY MOBILE ============ --}}
<div class="sidebar-overlay" id="sidebarOverlay"></div>

{{-- ============ MAIN WRAPPER ============ --}}
<div class="main-wrapper">

    {{-- TOPBAR --}}
    @include('layouts.partials.topbar')

    {{-- CONTENT --}}
    <div class="content-wrapper">
        {{-- BREADCRUMB --}}
        @hasSection('breadcrumb')
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    @yield('breadcrumb')
                </ol>
            </nav>
        @endif

        {{-- PAGE CONTENT --}}
        @yield('content')
    </div>
</div>

{{-- ============ SCRIPTS ============ --}}
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script src="https://cdn.jsdelivr.net/npm/flatpickr/dist/l10n/id.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>

<script>
    // ============ GLOBAL CSRF untuk AJAX ============
    $.ajaxSetup({
        headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' }
    });

    // ============ TOGGLE SIDEBAR (MOBILE) ============
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('sidebarOverlay');
    const toggler = document.getElementById('sidebarToggle');

    if (toggler) {
        toggler.addEventListener('click', () => {
            sidebar.classList.toggle('show');
            overlay.classList.toggle('show');
        });
    }
    if (overlay) {
        overlay.addEventListener('click', () => {
            sidebar.classList.remove('show');
            overlay.classList.remove('show');
        });
    }

    // ============ DARK MODE TOGGLE ============
    const darkToggle = document.getElementById('darkModeToggle');
    const htmlEl = document.documentElement;
    const savedTheme = localStorage.getItem('theme') || 'light';
    htmlEl.setAttribute('data-bs-theme', savedTheme);

    if (darkToggle) {
        darkToggle.addEventListener('click', () => {
            const current = htmlEl.getAttribute('data-bs-theme');
            const next = current === 'dark' ? 'light' : 'dark';
            htmlEl.setAttribute('data-bs-theme', next);
            localStorage.setItem('theme', next);
        });
    }

    // ============ SWEETALERT FLASH ============
    @if(session('success'))
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: @json(session('success')),
            timer: 3000,
            showConfirmButton: false,
            toast: true,
            position: 'top-end'
        });
    @endif
    @if(session('error'))
        Swal.fire({
            icon: 'error',
            title: 'Oops...',
            text: @json(session('error')),
            toast: true,
            position: 'top-end',
            timer: 4000,
            showConfirmButton: false
        });
    @endif

    // ============ AUTO DISMISS ALERTS ============
    setTimeout(() => {
        document.querySelectorAll('.alert-dismissible').forEach(el => {
            el.classList.remove('show');
        });
    }, 5000);
</script>

@stack('scripts')
</body>
</html>