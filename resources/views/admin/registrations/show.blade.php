@extends('layouts.admin')

@section('title', 'Detail Registrasi')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.registrations.index') }}">Registrasi</a></li>
    <li class="breadcrumb-item active">{{ $registration->no_registrasi }}</li>
@endsection

@section('content')

<x-page-header title="Detail Registrasi" subtitle="{{ $registration->no_registrasi }}">
    <x-slot:actions>
        <a href="{{ route('admin.registrations.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
    </x-slot:actions>
</x-page-header>

<div class="row g-3">
    {{-- ANTRIAN CARD --}}
    <div class="col-lg-4">
        <div class="card text-center bg-gradient text-white" 
             style="background: linear-gradient(135deg, #3b82f6, #6366f1);">
            <div class="card-body py-5">
                <div class="small opacity-75 mb-2">NOMOR ANTRIAN</div>
                <div style="font-size: 5rem; font-weight: 800; line-height: 1;">{{ $registration->antrian_number }}</div>
                <div class="mt-3">
                    <span class="badge bg-light text-dark">{{ $registration->status_label }}</span>
                </div>
            </div>
        </div>

        {{-- ACTION BUTTONS --}}
        <div class="card mt-3">
            <div class="card-body">
                <div class="d-grid gap-2">
                    @if($registration->status === 'menunggu')
                        <form action="{{ route('admin.registrations.panggil', $registration) }}" method="POST">
                            @csrf
                            <button class="btn btn-primary w-100">
                                <i class="bi bi-megaphone me-1"></i> Panggil Pasien
                            </button>
                        </form>
                    @endif
                    @if($registration->status === 'dipanggil')
                        <form action="{{ route('admin.registrations.periksa', $registration) }}" method="POST">
                            @csrf
                            <button class="btn btn-info w-100">
                                <i class="bi bi-clipboard-pulse me-1"></i> Mulai Periksa
                            </button>
                        </form>
                    @endif
                    @if($registration->status === 'diperiksa')
                        <form action="{{ route('admin.registrations.selesai', $registration) }}" method="POST">
                            @csrf
                            <button class="btn btn-success w-100">
                                <i class="bi bi-check2 me-1"></i> Selesai
                            </button>
                        </form>
                    @endif
                    @if(in_array($registration->status, ['menunggu', 'dipanggil']))
                        <form action="{{ route('admin.registrations.batal', $registration) }}" method="POST">
                            @csrf
                            <button class="btn btn-outline-danger w-100">
                                <i class="bi bi-x-lg me-1"></i> Batalkan
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- DETAIL --}}
    <div class="col-lg-8">
        <div class="card">
            <div class="card-body">
                <h6 class="fw-bold mb-3">Informasi Registrasi</h6>
                <table class="table table-sm">
                    <tr><th width="200">No. Registrasi</th><td><code>{{ $registration->no_registrasi }}</code></td></tr>
                    <tr><th>Tanggal Kunjungan</th><td>{{ $registration->tanggal_kunjungan->format('l, d F Y') }}</td></tr>
                    <tr><th>Pasien</th><td>
                        <strong>{{ $registration->patient->nama_lengkap }}</strong> 
                        ({{ $registration->patient->no_rm }})
                    </td></tr>
                    <tr><th>Dokter</th><td>{{ $registration->doctor->user->name ?? '-' }}</td></tr>
                    <tr><th>Poliklinik</th><td>{{ $registration->poliklinik->nama ?? '-' }}</td></tr>
                    <tr><th>Jenis Pasien</th><td><span class="badge bg-secondary">{{ strtoupper($registration->jenis_pasien) }}</span></td></tr>
                    <tr><th>Status</th><td><span class="badge bg-{{ $registration->status_badge }}">{{ $registration->status_label }}</span></td></tr>
                    <tr><th>Keluhan</th><td>{{ $registration->keluhan }}</td></tr>
                </table>
            </div>
        </div>
    </div>
</div>

@endsection