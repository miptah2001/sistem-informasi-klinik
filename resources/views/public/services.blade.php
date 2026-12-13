@extends('layouts.public')

@section('title', 'Layanan Kami')

@section('content')
<section class="hero" style="padding: 3rem 0;">
    <div class="container">
        <h1 class="mb-2">Layanan Kami</h1>
        <p class="lead mb-0">Berbagai layanan kesehatan untuk keluarga Anda</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="row g-4">
            @foreach($poliklinik as $p)
                <div class="col-md-6 col-lg-4">
                    <div class="card-service">
                        <div class="icon-circle"><i class="bi bi-hospital"></i></div>
                        <h5 class="fw-bold mb-2">{{ $p->nama }}</h5>
                        <p class="text-muted small mb-0">{{ $p->deskripsi }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endsection