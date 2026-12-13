<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    {{-- SEO --}}
    <title>@yield('title', config('clinic.name') . ' — Layanan Kesehatan Terpercaya')</title>
    <meta name="description" content="@yield('description', 'Klinik kesehatan terpercaya dengan dokter berpengalaman. Layanan lengkap, daftar online mudah, tanpa antri lama.')">
    <meta name="keywords" content="@yield('keywords', 'klinik, kesehatan, dokter, poliklinik, layanan medis, daftar online')">
    <meta name="author" content="{{ config('clinic.name') }}">
    
    {{-- Open Graph --}}
    <meta property="og:type" content="website">
    <meta property="og:title" content="@yield('title', config('clinic.name'))">
    <meta property="og:description" content="@yield('description', 'Klinik kesehatan terpercaya dengan dokter berpengalaman.')">
    <meta property="og:image" content="@yield('og_image', asset('images/og-default.jpg'))">
    <meta property="og:url" content="{{ url()->current() }}">
    
    {{-- Canonical --}}
    <link rel="canonical" href="{{ url()->current() }}">
    
    {{-- Bootstrap & Icons --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <style>
        :root {
            --primary: #00BFA6;
            --primary-dark: #009688;
            --secondary: #0E9B8E;
            --accent: #FFB703;
            --dark: #1E293B;
            --gray: #64748B;
            --light: #F8FAFC;
            --white: #FFFFFF;
        }

        body {
            font-family: 'Inter', -apple-system, system-ui, sans-serif;
            color: var(--dark);
            overflow-x: hidden;
        }

        h1, h2, h3, h4, h5, h6 {
            font-family: 'Poppins', sans-serif;
            font-weight: 700;
        }

        a { text-decoration: none; }

        /* ============ NAVBAR ============ */
        .navbar-public {
            background: rgba(255, 255, 255, 0.98);
            backdrop-filter: blur(10px);
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
            padding: 1rem 0;
            transition: all 0.3s;
        }

        .navbar-public.scrolled {
            padding: 0.5rem 0;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        }

        .navbar-brand {
            font-family: 'Poppins', sans-serif;
            font-weight: 800;
            font-size: 1.35rem;
            color: var(--dark) !important;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .navbar-brand-icon {
            width: 42px;
            height: 42px;
            background: linear-gradient(135deg, #ef4444, #ec4899);
            border-radius: 10px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.35rem;
            box-shadow: 0 4px 14px rgba(239, 68, 68, 0.35);
        }

        .navbar-nav .nav-link {
            color: var(--dark) !important;
            font-weight: 500;
            padding: 0.5rem 1rem !important;
            position: relative;
            transition: color 0.3s;
        }

        .navbar-nav .nav-link:hover,
        .navbar-nav .nav-link.active {
            color: var(--primary) !important;
        }

        .navbar-nav .nav-link.active::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 1rem;
            right: 1rem;
            height: 3px;
            background: var(--primary);
            border-radius: 3px;
        }

        .btn-hero {
           background: var(--primary);
            color: white !important;
            border: none;
            padding: 0.65rem 1.5rem;
            border-radius: 50px;
            font-weight: 600;
            box-shadow: 0 4px 14px rgba(0, 191, 166, 0.4);
            transition: all 0.3s;
        }

        .btn-hero:hover {
            background: var(--primary-dark);
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(0, 191, 166, 0.5);
        }

        /* ============ HERO ============ */
        .hero {
            background: linear-gradient(135deg, #00BFA6, #0E9B8E);
            color: white;
            padding: 6rem 0 4rem;
            position: relative;
            overflow: hidden;
        }

        .hero::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -20%;
            width: 800px;
            height: 800px;
            background: radial-gradient(circle, rgba(255,255,255,.1) 0%, transparent 70%);
            border-radius: 50%;
        }

        .hero::after {
            content: '';
            position: absolute;
            bottom: -40%;
            left: -20%;
            width: 600px;
            height: 600px;
            background: radial-gradient(circle, rgba(255,255,255,.08) 0%, transparent 70%);
            border-radius: 50%;
        }

        .hero h1 {
            font-size: clamp(2rem, 5vw, 3.5rem);
            font-weight: 800;
            line-height: 1.2;
            margin-bottom: 1.5rem;
        }

        .hero .lead {
            font-size: 1.1rem;
            opacity: 0.95;
            margin-bottom: 2rem;
        }

        .hero-icon {
            font-size: 15rem;
            opacity: 0.15;
            position: absolute;
            right: 5%;
            top: 50%;
            transform: translateY(-50%);
        }

        /* ============ SECTION ============ */
        .section { padding: 5rem 0; }

        .section-title {
            font-size: clamp(1.75rem, 3vw, 2.5rem);
            font-weight: 800;
            margin-bottom: 1rem;
        }

        .section-subtitle {
            color: var(--gray);
            font-size: 1.05rem;
            max-width: 600px;
            margin: 0 auto 3rem;
        }

        .section-label {
            display: inline-block;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: white;
            padding: 0.35rem 1rem;
            border-radius: 50px;
            font-size: 0.8rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            margin-bottom: 1rem;
        }

        /* ============ CARDS ============ */
        .card-service {
            border: none;
            border-radius: 1rem;
            padding: 2rem;
            background: white;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
            transition: all 0.3s;
            height: 100%;
            text-align: center;
        }

        .card-service:hover {
            transform: translateY(-8px);
            box-shadow: 0 12px 40px rgba(14, 165, 233, 0.15);
        }

        .card-service .icon-circle {
            width: 70px;
            height: 70px;
            background: linear-gradient(135deg, rgba(14, 165, 233, 0.1), rgba(99, 102, 241, 0.1));
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 1.25rem;
            color: var(--primary);
            font-size: 1.75rem;
        }

        .card-doctor {
            border: none;
            border-radius: 1rem;
            overflow: hidden;
            background: white;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
            transition: all 0.3s;
            height: 100%;
        }

        .card-doctor:hover {
            transform: translateY(-8px);
            box-shadow: 0 12px 40px rgba(0, 0, 0, 0.1);
        }

        .card-doctor img {
            height: 240px;
            object-fit: cover;
            width: 100%;
        }

        .card-article {
            border: none;
            border-radius: 1rem;
            overflow: hidden;
            background: white;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
            transition: all 0.3s;
            height: 100%;
        }

        .card-article:hover {
            transform: translateY(-8px);
            box-shadow: 0 12px 40px rgba(0, 0, 0, 0.1);
        }

        .card-article img {
            height: 200px;
            object-fit: cover;
            width: 100%;
        }

        .badge-category {
            display: inline-block;
            background: rgba(14, 165, 233, 0.1);
            color: var(--primary);
            padding: 0.3rem 0.75rem;
            border-radius: 50px;
            font-size: 0.75rem;
            font-weight: 600;
        }

                /* ============ FOOTER ============ */
        .footer {
            /* Menggunakan gradient Tosca gelap agar elegan */
            background: linear-gradient(135deg, #0E9B8E 0%, #00695C 100%);
            color: rgba(255, 255, 255, 0.8);
            padding: 4rem 0 2rem;
        }

        .footer h5 {
            color: #ffffff;
            font-weight: 700;
            margin-bottom: 1.5rem;
            font-size: 1rem;
        }

        .footer a {
            color: rgba(255, 255, 255, 0.8);
            transition: color 0.3s;
        }

        .footer a:hover {
            color: #ffffff;
            text-decoration: underline;
        }

        /* ... (biarkan kode ul, li, dan footer-social tetap sama) ... */

        /* Tombol Sosial Media di Footer */
        .footer-social a {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            background: rgba(255, 255, 255, 0.15); /* Background putih transparan */
            border-radius: 50%;
            margin-right: 0.5rem;
            transition: all 0.3s;
        }

        .footer-social a:hover {
            background: #ffffff; /* Hover jadi putih */
            color: #00BFA6; /* Icon jadi Tosca */
            transform: translateY(-3px);
            text-decoration: none;
        }

        .footer-bottom {
            border-top: 1px solid rgba(255, 255, 255, 0.15);
            padding-top: 2rem;
            margin-top: 3rem;
            font-size: 0.875rem;
            color: rgba(255, 255, 255, 0.6);
        }
        /* ============ WHATSAPP FLOAT ============ */
        .whatsapp-float {
            position: fixed;
            bottom: 30px;
            right: 30px;
            width: 60px;
            height: 60px;
            background: #25d366;
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.75rem;
            box-shadow: 0 4px 20px rgba(37, 211, 102, 0.5);
            z-index: 999;
            transition: all 0.3s;
            animation: pulse 2s infinite;
        }

        .whatsapp-float:hover {
            transform: scale(1.1);
            color: white;
        }

        @keyframes pulse {
            0%, 100% { box-shadow: 0 4px 20px rgba(37, 211, 102, 0.5); }
            50% { box-shadow: 0 4px 30px rgba(37, 211, 102, 0.8); }
        }

        @media (max-width: 768px) {
            .section { padding: 3rem 0; }
            .hero { padding: 4rem 0 2rem; }
            .hero-icon { display: none; }
        }
               
        .text-tosca { color: #00BFA6 !important; }
        .bg-tosca-light { background-color: rgba(0, 191, 166, 0.1) !important; }
        
        .hero-new {
            background-color: #F8FAFC; /* Background putih kebiruan */
            padding: 6rem 0;
            overflow: hidden;
        }

        .min-vh-85 { min-height: 85vh; }

        .btn-tosca {
            background-color: #00BFA6;
            color: white;
            border: none;
            font-weight: 600;
            border-radius: 8px;
            transition: all 0.3s;
        }
        .btn-tosca:hover {
            background-color: #0E9B8E;
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(0, 191, 166, 0.4);
        }

        /* --- EFEK LENGKUNGAN & FOTO --- */
        .hero-image-wrapper {
            display: flex;
            justify-content: center;
            align-items: center;
            position: relative;
        }

        .hero-curve-shape {
            display: none !important;
        }

        .hero-doctors-img {
            border-radius: 200px 200px 20px 20px;
        }

        @media (max-width: 991.98px) {
            .hero-new { padding: 4rem 0; text-align: center; }
            .hero-doctors-img { height: 400px; margin-top: 2rem; }
            .d-flex.gap-4.border-top { justify-content: center; border-top: none !important; padding-top: 1rem !important; }
            .border-start { border-left: none !important; padding-left: 0 !important; }
            .d-flex.gap-4 { gap: 2rem !important; }
        }

         .hero-doctor-photo {
            width: 100%;
            max-width: 450px; /* Lebar maksimal foto */
            height: 550px; /* Tinggi foto */
            object-fit: cover;
            /* Membuat bentuk kubah (melengkung di atas, kotak di bawah) */
            border-radius: 250px 250px 20px 20px; 
            border: 8px solid white; /* Bingkai putih tebal */
            box-shadow: 0 20px 40px rgba(0, 191, 166, 0.15); /* Bayangan hijau tosca yang lembut */
            position: relative;
            z-index: 2;
        }
        @media (max-width: 768px) {
            .hero-doctor-photo {
                height: 400px;
                max-width: 320px;
            }
        }
    </style>

    @stack('styles')
</head>
<body>

{{-- ============ NAVBAR ============ --}}
<nav class="navbar navbar-expand-lg navbar-public sticky-top" id="mainNavbar">
    <div class="container">
        <a class="navbar-brand" href="{{ route('home') }}">
            <span class="navbar-brand-icon">
                <i class="bi bi-heart-pulse-fill"></i>
            </span>
            {{ config('clinic.name') }}
        </a>

        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
            <i class="bi bi-list fs-1"></i>
        </button>

        <div class="collapse navbar-collapse" id="navMenu">
            <ul class="navbar-nav mx-auto">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Beranda</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('about') ? 'active' : '' }}" href="{{ route('about') }}">Tentang</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('services') ? 'active' : '' }}" href="{{ route('services') }}">Layanan</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('public.dokter*') ? 'active' : '' }}" href="{{ route('public.dokter') }}">Dokter</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('public.artikel*') ? 'active' : '' }}" href="{{ route('public.artikel') }}">Artikel</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('contact') ? 'active' : '' }}" href="{{ route('contact') }}">Kontak</a>
                </li>
            </ul>
            <div class="d-flex gap-2">
                <a href="{{ route('public.antrian') }}" class="btn btn-outline-primary rounded-pill px-3">
                    <i class="bi bi-search me-1"></i> Cek Antrian
                </a>
                <a href="{{ route('public.pendaftaran') }}" class="btn btn-hero">
                    <i class="bi bi-calendar-plus me-1"></i> Daftar Online
                </a>
                <a href="{{ route('login') }}" class="btn btn-dark rounded-pill px-3">
        <i class="bi bi-box-arrow-in-right me-1"></i> Login
    </a>
            </div>
        </div>
    </div>
</nav>

{{-- ============ CONTENT ============ --}}
@yield('content')

{{-- ============ FOOTER ============ --}}
<footer class="footer">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-4">
                <div class="navbar-brand mb-3" style="color: white !important;">
                    <span class="navbar-brand-icon">
                        <i class="bi bi-heart-pulse-fill"></i>
                    </span>
                    {{ config('clinic.name') }}
                </div>
                <p class="small mb-3">
                    Klinik kesehatan terpercaya dengan dokter berpengalaman dan layanan lengkap. 
                    Kesehatan Anda adalah prioritas kami.
                </p>
                <div class="footer-social">
                    <a href="#"><i class="bi bi-facebook"></i></a>
                    <a href="#"><i class="bi bi-instagram"></i></a>
                    <a href="#"><i class="bi bi-twitter-x"></i></a>
                    <a href="#"><i class="bi bi-youtube"></i></a>
                </div>
            </div>

            <div class="col-lg-2 col-md-4">
                <h5>Quick Links</h5>
                <ul>
                    <li><a href="{{ route('home') }}">Beranda</a></li>
                    <li><a href="{{ route('about') }}">Tentang Kami</a></li>
                    <li><a href="{{ route('services') }}">Layanan</a></li>
                    <li><a href="{{ route('public.dokter') }}">Dokter</a></li>
                    <li><a href="{{ route('public.artikel') }}">Artikel</a></li>
                </ul>
            </div>

            <div class="col-lg-3 col-md-4">
                <h5>Kontak</h5>
                <ul>
                    <li>
                        <i class="bi bi-geo-alt-fill me-2 text-primary"></i>
                        {{ config('clinic.address') }}
                    </li>
                    <li>
                        <i class="bi bi-telephone-fill me-2 text-primary"></i>
                        {{ config('clinic.phone') }}
                    </li>
                    <li>
                        <i class="bi bi-envelope-fill me-2 text-primary"></i>
                        info@kliniksehat.com
                    </li>
                </ul>
            </div>

            <div class="col-lg-3 col-md-4">
                <h5>Jam Operasional</h5>
                <ul>
                    <li class="d-flex justify-content-between">
                        <span>Senin - Jumat</span>
                        <strong class="text-white">08:00 - 20:00</strong>
                    </li>
                    <li class="d-flex justify-content-between">
                        <span>Sabtu</span>
                        <strong class="text-white">08:00 - 16:00</strong>
                    </li>
                    <li class="d-flex justify-content-between">
                        <span>Minggu</span>
                        <strong class="text-white">Tutup</strong>
                    </li>
                </ul>
            </div>
        </div>

        <div class="footer-bottom text-center">
            <p class="mb-0">
                &copy; {{ now()->year }} {{ config('clinic.name') }}. All rights reserved.
            </p>
        </div>
    </div>
</footer>

{{-- WHATSAPP FLOAT --}}
<a href="https://wa.me/6281234567890" target="_blank" class="whatsapp-float" title="Chat WhatsApp">
    <i class="bi bi-whatsapp"></i>
</a>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Navbar scroll effect
    window.addEventListener('scroll', () => {
        const navbar = document.getElementById('mainNavbar');
        if (navbar) {
            navbar.classList.toggle('scrolled', window.scrollY > 50);
        }
    });
</script>

@stack('scripts')

</script>
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
    AOS.init({
        duration: 800, // Durasi animasi
        once: true,    // Animasi hanya berjalan sekali
        offset: 100,   // Jarak scroll sebelum animasi muncul
    });
</script>
</body>
</html>