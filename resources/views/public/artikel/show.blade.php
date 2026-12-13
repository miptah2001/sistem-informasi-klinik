@extends('layouts.public')

@section('title', $article->judul . ' — ' . config('clinic.name'))
@section('description', $article->ringkasan ?? Str::limit(strip_tags($article->konten), 160))
@section('og_image', $article->thumbnail_url)

@section('content')

<section class="hero" style="padding: 3rem 0;">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-white-50">Beranda</a></li>
                <li class="breadcrumb-item"><a href="{{ route('public.artikel') }}" class="text-white-50">Artikel</a></li>
                <li class="breadcrumb-item active text-white text-truncate" style="max-width: 300px;">
                    {{ $article->judul }}
                </li>
            </ol>
        </nav>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <article>
                    <span class="badge-category mb-3 d-inline-block">{{ $article->kategori }}</span>
                    <h1 class="fw-bold mb-3">{{ $article->judul }}</h1>

                    <div class="d-flex flex-wrap gap-3 text-muted small mb-4 pb-3 border-bottom">
                        <span><i class="bi bi-calendar3 me-1"></i>{{ $article->published_at->format('d F Y') }}</span>
                        <span><i class="bi bi-person me-1"></i>{{ $article->author->name ?? 'Admin' }}</span>
                        <span><i class="bi bi-eye me-1"></i>{{ $article->views }} views</span>
                    </div>

                    <img src="{{ $article->thumbnail_url }}" class="img-fluid rounded-3 mb-4 w-100" alt="{{ $article->judul }}">

                    <div class="article-content" style="font-size: 1.05rem; line-height: 1.8;">
                        {!! nl2br(e($article->konten)) !!}
                    </div>

                    <div class="mt-5 pt-4 border-top d-flex gap-2">
                        <span class="text-muted small me-2">Bagikan:</span>
                        <a href="https://facebook.com/sharer/sharer.php?u={{ urlencode(url()->current()) }}" 
                           target="_blank" class="btn btn-sm btn-outline-primary rounded-circle">
                            <i class="bi bi-facebook"></i>
                        </a>
                        <a href="https://twitter.com/intent/tweet?url={{ urlencode(url()->current()) }}&text={{ urlencode($article->judul) }}" 
                           target="_blank" class="btn btn-sm btn-outline-info rounded-circle">
                            <i class="bi bi-twitter-x"></i>
                        </a>
                        <a href="https://wa.me/?text={{ urlencode($article->judul . ' ' . url()->current()) }}" 
                           target="_blank" class="btn btn-sm btn-outline-success rounded-circle">
                            <i class="bi bi-whatsapp"></i>
                        </a>
                    </div>
                </article>

                @if($related->isNotEmpty())
                    <div class="mt-5">
                        <h4 class="fw-bold mb-4">Artikel Terkait</h4>
                        <div class="row g-3">
                            @foreach($related as $r)
                                <div class="col-md-4">
                                    <a href="{{ route('public.artikel.detail', $r->slug) }}" class="text-decoration-none">
                                        <div class="card-article">
                                            <img src="{{ $r->thumbnail_url }}" style="height: 140px; object-fit: cover;">
                                            <div class="p-3">
                                                <h6 class="fw-bold text-dark mb-0 small">{{ Str::limit($r->judul, 60) }}</h6>
                                            </div>
                                        </div>
                                    </a>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</section>

@endsection