@extends('layouts.public')

@section('title', 'Pendaftaran Berhasil')

@section('content')

<section class="section" style="min-height: 80vh; display: flex; align-items: center;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-6">
                <div class="card border-0 shadow-lg rounded-4 text-center overflow-hidden">
                    <div class="p-4 text-white" style="background: linear-gradient(135deg, #10b981, #059669);">
                        <i class="bi bi-check-circle-fill" style="font-size: 4rem;"></i>
                        <h2 class="fw-bold mt-3 mb-1">Pendaftaran Berhasil!</h2>
                        <p class="mb-0 opacity-90">Anda berhasil terdaftar</p>
                    </div>
                    <div class="card-body p-4">
                        <div class="bg-light rounded-3 p-4 mb-3">
                            <div class="text-muted small">Nomor Registrasi</div>
                            <h3 class="fw-bold mb-0">{{ $registration->no_registrasi }}</h3>
                        </div>

                        <div class="row g-3 text-start mb-4">
                            <div class="col-6">
                                <div class="small text-muted">No. Antrian</div>
                                <div class="fw-bold fs-3 text-primary">{{ $registration->antrian_number }}</div>
                            </div>
                            <div class="col-6">
                                <div class="small text-muted">Tanggal</div>
                                <div class="fw-semibold">{{ $registration->tanggal_kunjungan->format('d M Y') }}</div>
                            </div>
                            <div class="col-12">
                                <div class="small text-muted">Pasien</div>
                                <div class="fw-semibold">{{ $registration->patient->nama_lengkap }}</div>
                            </div>
                            <div class="col-12">
                                <div class="small text-muted">Dokter</div>
                                <div class="fw-semibold">{{ $registration->doctor->user->name }}</div>
                            </div>
                            <div class="col-12">
                                <div class="small text-muted">Poliklinik</div>
                                <div class="fw-semibold">{{ $registration->poliklinik->nama }}</div>
                            </div>
                        </div>

                        <div class="alert alert-warning small mb-3">
                            <i class="bi bi-info-circle me-1"></i>
                            <strong>Simpan nomor registrasi Anda!</strong> Gunakan untuk cek status antrian.
                        </div>

                        <div class="d-grid gap-2">
                            <a href="{{ route('public.antrian.show', ['no_registrasi' => $registration->no_registrasi]) }}" 
                               class="btn btn-hero">
                                <i class="bi bi-search me-1"></i> Cek Status Antrian
                            </a>
                            <a href="{{ route('home') }}" class="btn btn-outline-secondary">
                                Kembali ke Beranda
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection