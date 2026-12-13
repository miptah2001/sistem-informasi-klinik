@extends('layouts.admin')

@section('title', 'Detail Poliklinik')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.poliklinik.index') }}">Poliklinik</a></li>
    <li class="breadcrumb-item active">{{ $poliklinik->nama }}</li>
@endsection

@section('content')

<x-page-header title="{{ $poliklinik->nama }}" subtitle="Kode: {{ $poliklinik->kode }}">
    <x-slot:actions>
        <a href="{{ route('admin.poliklinik.edit', $poliklinik) }}" class="btn btn-warning">
            <i class="bi bi-pencil me-1"></i> Edit
        </a>
        <a href="{{ route('admin.poliklinik.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
    </x-slot:actions>
</x-page-header>

<div class="row g-3">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-body">
                <h6 class="fw-bold mb-3">Informasi</h6>
                <table class="table table-sm">
                    <tr><th width="180">Kode</th><td><span class="badge bg-secondary">{{ $poliklinik->kode }}</span></td></tr>
                    <tr><th>Nama</th><td>{{ $poliklinik->nama }}</td></tr>
                    <tr><th>Kepala Poli</th><td>{{ $poliklinik->kepalaPoli->user->name ?? '-' }}</td></tr>
                    <tr><th>Status</th><td>
                        @if($poliklinik->is_active)
                            <span class="badge bg-success">Aktif</span>
                        @else
                            <span class="badge bg-secondary">Nonaktif</span>
                        @endif
                    </td></tr>
                    <tr><th>Deskripsi</th><td>{{ $poliklinik->deskripsi ?: '-' }}</td></tr>
                </table>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card">
            <div class="card-body">
                <h6 class="fw-bold mb-3">Dokter di Poli Ini ({{ $poliklinik->doctors->count() }})</h6>
                @forelse($poliklinik->doctors as $d)
                    <div class="d-flex align-items-center gap-2 py-2 border-bottom">
                        <img src="{{ $d->photo_url }}" class="rounded-circle" width="36" height="36" style="object-fit:cover;">
                        <div>
                            <div class="fw-semibold small">{{ $d->name }}</div>
                            <div class="text-muted" style="font-size: .75rem;">{{ $d->spesialisasi }}</div>
                        </div>
                    </div>
                @empty
                    <p class="text-muted small mb-0">Belum ada dokter.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>

@endsection