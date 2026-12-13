@extends('layouts.public')

@section('title', config('clinic.name') . ' — Layanan Kesehatan Terpercaya')
@section('description', 'Klinik kesehatan terpercaya dengan dokter berpengalaman. Layanan lengkap, daftar online mudah, tanpa antri lama.')

@section('content')

{{-- ============ HERO SECTION ============ --}}
<section class="hero-new position-relative">
    <div class="container position-relative z-2">
        <div class="row align-items-center min-vh-85">
            
            {{-- KIRI: Teks & Tombol (Muncul dari Kiri) --}}
            <div class="col-lg-6 mb-5 mb-lg-0" data-aos="fade-right" data-aos-delay="100">
                <span class="badge bg-tosca-light text-tosca mb-3 px-3 py-2 rounded-pill fw-semibold">
                    <i class="bi bi-shield-check me-1"></i> Pelayanan Medis Terbaik
                </span>
                
                <h1 class="display-4 fw-bold mb-4" style="color: #1E293B; line-height: 1.2;">
                    Layanan Medis <br>
                    <span class="text-tosca">Terbaik Untuk Anda</span>
                </h1>
                
                <p class="lead text-muted mb-5" style="font-size: 1.1rem; max-width: 500px;">
                    Kami menyediakan layanan kesehatan profesional dengan dokter berpengalaman dan fasilitas modern untuk keluarga Anda.
                </p>
                
                <div class="d-flex flex-wrap gap-3 mb-5">
                    <a href="{{ route('public.pendaftaran') }}" class="btn btn-tosca btn-lg px-4 py-3">
                        Daftar Online
                    </a>
                    <a href="{{ route('public.antrian') }}" class="btn btn-outline-secondary btn-lg px-4 py-3 bg-white">
                        <i class="bi bi-search me-2"></i> Cek Antrian
                    </a>
                </div>

                {{-- Mini Stats --}}
                <div class="d-flex gap-4 border-top pt-4" style="max-width: 450px;">
                    <div>
                        <h4 class="fw-bold mb-0 text-tosca">10+</h4>
                        <div class="small text-muted">Dokter Ahli</div>
                    </div>
                    <div class="border-start ps-4">
                        <h4 class="fw-bold mb-0 text-tosca">5+</h4>
                        <div class="small text-muted">Poliklinik</div>
                    </div>
                    <div class="border-start ps-4">
                        <h4 class="fw-bold mb-0 text-tosca">4.9</h4>
                        <div class="small text-muted">Rating Pasien</div>
                    </div>
                </div>
            </div>

            {{-- KANAN: Foto Dokter (Muncul dari Kanan) --}}
            <div class="col-lg-6 position-relative hero-image-wrapper" data-aos="fade-left" data-aos-delay="200">
                <div class="hero-curve-shape"></div>
                <img src="{{ asset('images/dokter-hero.jpg') }}" 
                     alt="Dokter Klinik" 
                     class="position-relative z-1 hero-doctor-photo">
            </div>

        </div>
    </div>
</section>

{{-- ============ LAYANAN ============ --}}
<section class="section">
    <div class="container">
        <div class="text-center mb-5" data-aos="fade-up">
            <span class="section-label">Layanan</span>
            <h2 class="section-title">Poliklinik Kami</h2>
            <p class="section-subtitle">Berbagai layanan kesehatan lengkap untuk keluarga Anda</p>
        </div>

        <div class="row g-4">
            @foreach($poliklinik as $poli)
                {{-- Card muncul dari bawah dengan delay berurutan --}}
                <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="{{ $loop->index * 100 }}">
                    <div class="card-service">
                        <div class="icon-circle">
                            <i class="bi bi-hospital"></i>
                        </div>
                        <h5 class="fw-bold mb-2">{{ $poli->nama }}</h5>
                        <p class="text-muted small mb-0">{{ Str::limit($poli->deskripsi, 100) }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ============ DOKTER ============ --}}
<section class="section bg-light">
    <div class="container">
        <div class="text-center mb-5" data-aos="fade-up">
            <span class="section-label">Tim Medis</span>
            <h2 class="section-title">Dokter Berpengalaman</h2>
            <p class="section-subtitle">Diperiksa oleh dokter spesialis yang ahli di bidangnya</p>
        </div>

        <div class="row g-4">
            @foreach($doctors as $d)
                {{-- Card dokter muncul membesar (Zoom-in) --}}
                <div class="col-md-6 col-lg-3" data-aos="zoom-in" data-aos-delay="{{ $loop->index * 100 }}">
                    <a href="{{ route('public.dokter.detail', $d) }}" class="text-decoration-none">
                        <div class="card-doctor">
                            <img src="{{ $d->photo_url }}" alt="{{ $d->name }}" style="object-fit: cover;">
                            <div class="p-3 text-center">
                                <h6 class="fw-bold mb-1">{{ $d->name }}</h6>
                                <p class="text-primary small mb-2">{{ $d->spesialisasi }}</p>
                                <span class="badge-category">{{ $d->poliklinik->nama ?? 'Umum' }}</span>
                            </div>
                        </div>
                    </a>
                </div>
            @endforeach
        </div>

        <div class="text-center mt-5" data-aos="fade-up">
            <a href="{{ route('public.dokter') }}" class="btn btn-hero btn-lg">
                Lihat Semua Dokter <i class="bi bi-arrow-right ms-1"></i>
            </a>
        </div>
    </div>
</section>

{{-- ============ ARTIKEL ============ --}}
<section class="section">
    <div class="container">
        <div class="text-center mb-5" data-aos="fade-up">
            <span class="section-label">Blog Kesehatan</span>
            <h2 class="section-title">Artikel Terbaru</h2>
            <p class="section-subtitle">Informasi kesehatan terpercaya untuk hidup lebih sehat</p>
        </div>

        <div class="row g-4">
            @foreach($articles as $a)
                <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="{{ $loop->index * 100 }}">
                    <a href="{{ route('public.artikel.detail', $a->slug) }}" class="text-decoration-none">
                        <div class="card-article">
                            <img src="{{ $a->thumbnail_url }}" alt="{{ $a->judul }}">
                            <div class="p-3">
                                <span class="badge-category mb-2 d-inline-block">{{ $a->kategori }}</span>
                                <h6 class="fw-bold text-dark mb-2">{{ $a->judul }}</h6>
                                <p class="text-muted small mb-0">{{ Str::limit($a->ringkasan, 100) }}</p>
                                <div class="d-flex align-items-center justify-content-between mt-3 pt-3 border-top">
                                    <small class="text-muted">
                                        <i class="bi bi-calendar3 me-1"></i>{{ $a->published_at->format('d M Y') }}
                                    </small>
                                    <small class="text-primary fw-semibold">Baca <i class="bi bi-arrow-right"></i></small>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
            @endforeach
        </div>

        <div class="text-center mt-5" data-aos="fade-up">
            <a href="{{ route('public.artikel') }}" class="btn btn-outline-primary btn-lg rounded-pill">
                Lihat Semua Artikel <i class="bi bi-arrow-right ms-1"></i>
            </a>
        </div>
    </div>
</section>

{{-- ============ CTA ============ --}}
<section class="section">
    <div class="container">
        {{-- Kotak CTA muncul membesar --}}
        <div class="rounded-4 p-5 text-center text-white" 
             style="background: linear-gradient(135deg, #00BFA6, #0E9B8E);"
             data-aos="zoom-in">
            <h2 class="fw-bold mb-3">Siap Daftar Online?</h2>
            <p class="lead mb-4">Daftar hanya butuh 1 menit. Tanpa antri, hemat waktu Anda.</p>
            <a href="{{ route('public.pendaftaran') }}" class="btn btn-light btn-lg px-5 fw-semibold text-tosca">
                <i class="bi bi-calendar-plus me-2"></i> Daftar Sekarang
            </a>
        </div>
    </div>
</section>

{{-- ============ FAQ ============ --}}
<section class="section bg-light">
    <div class="container">
        <div class="text-center mb-5" data-aos="fade-up">
            <span class="section-label">FAQ</span>
            <h2 class="section-title">Pertanyaan Umum</h2>
        </div>

        <div class="row justify-content-center">
            <div class="col-lg-8" data-aos="fade-left" data-aos-delay="100">
                <div class="accordion" id="faqAccordion">
                    @foreach([
                        ['q' => 'Bagaimana cara mendaftar online?', 'a' => 'Klik tombol "Daftar Online", isi data diri Anda, pilih dokter & jadwal, kemudian simpan. Anda akan mendapatkan nomor antrian otomatis.'],
                        ['q' => 'Apakah bisa menggunakan BPJS?', 'a' => 'Ya, kami menerima pasien BPJS. Pastikan membawa kartu BPJS dan rujukan (jika diperlukan) saat datang.'],
                        ['q' => 'Berapa biaya konsultasi dokter?', 'a' => 'Biaya konsultasi bervariasi tergantung dokter dan spesialisasi, mulai dari Rp 75.000. Detail biaya tertera di halaman dokter.'],
                        ['q' => 'Bagaimana cara cek nomor antrian?', 'a' => 'Klik menu "Cek Antrian", masukkan nomor registrasi yang Anda terima saat mendaftar. Status antrian akan muncul.'],
                        ['q' => 'Apakah bisa membatalkan pendaftaran?', 'a' => 'Bisa. Hubungi kami via telepon atau WhatsApp maksimal H-1 sebelum jadwal kunjungan.'],
                    ] as $i => $faq)
                        <div class="accordion-item border-0 mb-2 rounded-3 overflow-hidden">
                            <h2 class="accordion-header">
                                <button class="accordion-button {{ $i > 0 ? 'collapsed' : '' }} fw-semibold" 
                                        type="button" data-bs-toggle="collapse" data-bs-target="#faq{{ $i }}">
                                    {{ $faq['q'] }}
                                </button>
                            </h2>
                            <div id="faq{{ $i }}" class="accordion-collapse collapse {{ $i === 0 ? 'show' : '' }}" 
                                 data-bs-parent="#faqAccordion">
                                <div class="accordion-body text-muted">{{ $faq['a'] }}</div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>

@endsection