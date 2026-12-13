@extends('layouts.public')

@section('title', 'Artikel Kesehatan — ' . config('clinic.name'))
@section('description', 'Baca artikel kesehatan terpercaya dari tim dokter kami.')

@section('content')

<section class="hero" style="padding: 3rem 0;">
    <div class="container">
        <h1 class="mb-2">Artikel Kesehatan</h1>
        <p class="lead mb-0">Informasi kesehatan terpercaya untuk hidup lebih sehat</p>
    </div>
</section>

<section class="section">
    <div class="container">
        {{-- FILTER --}}
        <div class="row mb-4">
            <div class="col-md-8">
                <div class="d-flex gap-2 flex-wrap">
                    <a href="{{ route('public.artikel') }}" 
                       class="btn btn-sm {{ !request('kategori') ? 'btn-hero' : 'btn-outline-secondary' }} rounded-pill">
                        Semua
                    </a>
                    @foreach($kategoris as $k)
                        <a href="{{ route('public.artikel', ['kategori' => $k]) }}" 
                           class="btn btn-sm {{ request('kategori') == $k ? 'btn-hero' : 'btn-outline-secondary' }} rounded-pill">
                            {{ $k }}
                        </a>
                    @endforeach
                </div>
            </div>
            <div class="col-md-4">
                <form method="GET">
                    <div class="input-group">
                        <input type="text" name="search" class="form-control rounded-pill-start" 
                               placeholder="Cari artikel..." value="{{ request('search') }}">
                        <button class="btn btn-hero rounded-pill-end"><i class="bi bi-search"></i></button>
                    </div>
                </form>
            </div>
        </div>

        {{-- ARTICLES --}}
        @if($articles->isEmpty())
            <div class="text-center py-5">
                <i class="bi bi-newspaper display-1 text-muted"></i>
                <h5 class="mt-3">Tidak ada artikel</h5>
                <p class="text-muted">Coba dengan kata kunci lain.</p>
            </div>
        @else
            <div class="row g-4">
                @foreach($articles as $a)
                    <div class="col-md-6 col-lg-4">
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
                                        <small class="text-muted">
                                            <i class="bi bi-eye me-1"></i>{{ $a->views }}
                                        </small>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                @endforeach
            </div>

            <div class="mt-4 d-flex justify-content-center">
                {{ $articles->links() }}
            </div>
        @endif
    </div>
</section>

@endsection