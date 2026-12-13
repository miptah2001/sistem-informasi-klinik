@extends('layouts.public')

@section('title', 'Tim Dokter — ' . config('clinic.name'))
@section('description', 'Kenali tim dokter berpengalaman kami. Temukan dokter spesialis sesuai kebutuhan Anda.')

@section('content')

<section class="hero" style="padding: 3rem 0;">
    <div class="container">
        <h1 class="mb-2">Tim Dokter Kami</h1>
        <p class="lead mb-0">Diperiksa oleh dokter spesialis yang ahli di bidangnya</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="row g-4">
            @foreach($doctors as $d)
                <div class="col-md-6 col-lg-3">
                    <a href="{{ route('public.dokter.detail', $d) }}" class="text-decoration-none">
                        <div class="card-doctor">
                            <img src="{{ $d->photo_url }}" alt="{{ $d->name }}" style="height: 280px; object-fit: cover;">
                            <div class="p-3 text-center">
                                <h6 class="fw-bold mb-1">{{ $d->name }}</h6>
                                <p class="text-primary small mb-2">{{ $d->spesialisasi }}</p>
                                <span class="badge-category">{{ $d->poliklinik->nama ?? 'Umum' }}</span>
                                <div class="small text-muted mt-2">
                                    <i class="bi bi-cash-coin me-1"></i>
                                    Rp {{ number_format($d->biaya_konsultasi, 0, ',', '.') }}
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
            @endforeach
        </div>
    </div>
</section>

@endsection