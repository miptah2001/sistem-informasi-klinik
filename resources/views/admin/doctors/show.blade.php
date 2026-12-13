@extends('layouts.admin')

@section('title', 'Detail Dokter')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.doctors.index') }}">Dokter</a></li>
    <li class="breadcrumb-item active">{{ $doctor->name }}</li>
@endsection

@section('content')

<x-page-header title="{{ $doctor->name }}" subtitle="{{ $doctor->spesialisasi }}">
    <x-slot:actions>
        <a href="{{ route('admin.doctors.edit', $doctor) }}" class="btn btn-warning">
            <i class="bi bi-pencil me-1"></i> Edit
        </a>
        <a href="{{ route('admin.doctors.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
    </x-slot:actions>
</x-page-header>

<div class="row g-3">
    <div class="col-lg-4">
        <div class="card">
            <div class="card-body text-center">
                <img src="{{ $doctor->photo_url }}" class="rounded-circle mb-3" 
                     width="150" height="150" style="object-fit: cover;">
                <h5 class="fw-bold mb-1">{{ $doctor->name }}</h5>
                <p class="text-muted small mb-2">{{ $doctor->spesialisasi }}</p>
                @if($doctor->is_active)
                    <span class="badge bg-success">Aktif</span>
                @else
                    <span class="badge bg-secondary">Nonaktif</span>
                @endif
            </div>
        </div>
    </div>
    <div class="col-lg-8">
        <div class="card">
            <div class="card-body">
                <h6 class="fw-bold mb-3">Detail</h6>
                <table class="table table-sm">
                    <tr><th width="180">Email</th><td>{{ $doctor->user->email }}</td></tr>
                    <tr><th>Telepon</th><td>{{ $doctor->user->phone ?: '-' }}</td></tr>
                    <tr><th>No. SIP</th><td>{{ $doctor->sip_number }}</td></tr>
                    <tr><th>Poliklinik</th><td>{{ $doctor->poliklinik->nama ?? '-' }}</td></tr>
                    <tr><th>Biaya Konsultasi</th><td>Rp {{ number_format($doctor->biaya_konsultasi, 0, ',', '.') }}</td></tr>
                    <tr><th>Bio</th><td>{{ $doctor->bio ?: '-' }}</td></tr>
                </table>
            </div>
        </div>
    </div>
</div>

@endsection