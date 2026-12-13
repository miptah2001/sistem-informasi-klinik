@extends('layouts.public')

@section('title', 'Tentang Kami')

@section('content')
<section class="hero" style="padding: 3rem 0;">
    <div class="container">
        <h1 class="mb-2">Tentang Kami</h1>
        <p class="lead mb-0">Mengenal lebih dekat {{ config('clinic.name') }}</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-6">
                <h2 class="fw-bold mb-3">Visi</h2>
                <p class="text-muted">Menjadi klinik kesehatan terpercaya pilihan utama masyarakat dengan pelayanan prima dan profesional.</p>
                <h2 class="fw-bold mb-3 mt-4">Misi</h2>
                <ul class="text-muted">
                    <li class="mb-2">Memberikan pelayanan kesehatan yang bermutu dan terjangkau</li>
                    <li class="mb-2">Meningkatkan profesionalisme SDM kesehatan</li>
                    <li class="mb-2">Mengutamakan kepuasan dan keselamatan pasien</li>
                    <li class="mb-2">Menerapkan teknologi informasi dalam pelayanan</li>
                </ul>
            </div>
            <div class="col-lg-6">
                <div class="rounded-4 p-4 shadow-sm" style="background: linear-gradient(135deg, #00BFA6, #0E9B8E); color: white;">
                    <h3 class="fw-bold mb-3">Kenapa Memilih Kami?</h3>
                    <ul class="list-unstyled">
                        <li class="mb-3"><i class="bi bi-check-circle-fill me-2"></i>Dokter berpengalaman & spesialis</li>
                        <li class="mb-3"><i class="bi bi-check-circle-fill me-2"></i>Peralatan medis modern</li>
                        <li class="mb-3"><i class="bi bi-check-circle-fill me-2"></i>Pelayanan cepat & ramah</li>
                        <li class="mb-3"><i class="bi bi-check-circle-fill me-2"></i>Daftar online tanpa antri</li>
                        <li><i class="bi bi-check-circle-fill me-2"></i>Harga terjangkau</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection