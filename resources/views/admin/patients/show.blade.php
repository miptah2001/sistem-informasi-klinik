@extends('layouts.admin')

@section('title', 'Detail Pasien')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.patients.index') }}">Pasien</a></li>
    <li class="breadcrumb-item active">{{ $patient->nama_lengkap }}</li>
@endsection

@section('content')

<x-page-header 
    title="{{ $patient->nama_lengkap }}"
    subtitle="No. RM: {{ $patient->no_rm }}">
    <x-slot:actions>
        <a href="{{ route('admin.patients.edit', $patient) }}" class="btn btn-warning">
            <i class="bi bi-pencil me-1"></i> Edit
        </a>
        <a href="{{ route('admin.patients.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
    </x-slot:actions>
</x-page-header>

<div class="row g-3">
    {{-- KARTU PROFIL --}}
    <div class="col-lg-4">
        <div class="card">
            <div class="card-body text-center">
                <img src="{{ $patient->photo_url }}" 
                     class="rounded-circle mb-3" width="130" height="130"
                     style="object-fit: cover;">
                <h5 class="fw-bold mb-1">{{ $patient->nama_lengkap }}</h5>
                <p class="text-muted small mb-2">
                    {{ $patient->tempat_lahir }}, {{ $patient->tanggal_lahir?->format('d F Y') }}
                </p>
                <div class="d-flex justify-content-center gap-2 mb-2">
                    <span class="badge bg-primary">{{ $patient->no_rm }}</span>
                    <span class="badge bg-danger">{{ $patient->golongan_darah }}</span>
                    <span class="badge bg-info">{{ $patient->umur }} th</span>
                </div>
                <p class="small text-muted mb-0">{{ $patient->jenis_kelamin_text }}</p>
            </div>
        </div>

        {{-- ALERT ALERGI --}}
        @if($patient->alergi)
            <div class="alert alert-warning mt-3">
                <h6 class="fw-bold mb-1">
                    <i class="bi bi-exclamation-triangle-fill"></i> Alergi
                </h6>
                <p class="mb-0 small">{{ $patient->alergi }}</p>
            </div>
        @endif

        {{-- RIWAYAT PENYAKIT --}}
        @if($patient->riwayat_penyakit)
            <div class="alert alert-info mt-3">
                <h6 class="fw-bold mb-1">
                    <i class="bi bi-clipboard-pulse"></i> Riwayat Penyakit
                </h6>
                <p class="mb-0 small">{{ $patient->riwayat_penyakit }}</p>
            </div>
        @endif
    </div>

    {{-- DETAIL INFO --}}
    <div class="col-lg-8">
        <div class="card">
            <div class="card-body">
                <h6 class="fw-bold mb-3">
                    <i class="bi bi-person-vcard me-1"></i> Data Identitas
                </h6>
                <table class="table table-sm">
                    <tr>
                        <th width="200">NIK</th>
                        <td><code>{{ $patient->nik }}</code></td>
                    </tr>
                    <tr>
                        <th>Nama Lengkap</th>
                        <td>{{ $patient->nama_lengkap }}</td>
                    </tr>
                    <tr>
                        <th>Tempat, Tanggal Lahir</th>
                        <td>{{ $patient->tempat_lahir }}, {{ $patient->tanggal_lahir?->format('d F Y') }} ({{ $patient->umur }} tahun)</td>
                    </tr>
                    <tr>
                        <th>Jenis Kelamin</th>
                        <td>{{ $patient->jenis_kelamin_text }}</td>
                    </tr>
                    <tr>
                        <th>Golongan Darah</th>
                        <td>{{ $patient->golongan_darah }}</td>
                    </tr>
                    <tr>
                        <th>Agama</th>
                        <td>{{ $patient->agama ?: '-' }}</td>
                    </tr>
                    <tr>
                        <th>Status Pernikahan</th>
                        <td>{{ $patient->status_pernikahan_text }}</td>
                    </tr>
                    <tr>
                        <th>Pekerjaan</th>
                        <td>{{ $patient->pekerjaan ?: '-' }}</td>
                    </tr>
                </table>

                <h6 class="fw-bold mb-3 mt-4">
                    <i class="bi bi-telephone me-1"></i> Kontak & Alamat
                </h6>
                <table class="table table-sm">
                    <tr>
                        <th width="200">No. Telepon</th>
                        <td>{{ $patient->no_telp }}</td>
                    </tr>
                    <tr>
                        <th>Email</th>
                        <td>{{ $patient->email ?: '-' }}</td>
                    </tr>
                    <tr>
                        <th>Alamat</th>
                        <td>{{ $patient->alamat }}</td>
                    </tr>
                    <tr>
                        <th>Penanggung Jawab</th>
                        <td>{{ $patient->nama_penanggung_jawab ?: '-' }}</td>
                    </tr>
                    <tr>
                        <th>No. Telp PJ</th>
                        <td>{{ $patient->no_telp_penanggung_jawab ?: '-' }}</td>
                    </tr>
                </table>
            </div>
        </div>

        {{-- RIWAYAT KUNJUNGAN (Masih placeholder) --}}
        <div class="card mt-3">
            <div class="card-body">
                <h6 class="fw-bold mb-3">
                    <i class="bi bi-clock-history me-1"></i> Riwayat Kunjungan
                </h6>
                <x-empty-state 
                    icon="clipboard2-pulse"
                    title="Belum ada riwayat"
                    message="Riwayat kunjungan akan muncul setelah modul registrasi dibuat." />
            </div>
        </div>
    </div>
</div>

@endsection