@extends('layouts.public')

@section('title', 'Cek Status Antrian — ' . config('clinic.name'))
@section('description', 'Cek status antrian Anda secara real-time. Masukkan nomor registrasi.')

@section('content')

<section class="hero" style="padding: 3rem 0;">
    <div class="container">
        <h1 class="mb-2">Cek Status Antrian</h1>
        <p class="lead mb-0">Masukkan nomor registrasi Anda untuk melihat status</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-6">

                {{-- FORM PENCARIAN --}}
                <div class="card border-0 shadow-sm rounded-4 mb-4">
                    <div class="card-body p-4">
                        <form method="GET" action="{{ route('public.antrian.show') }}">
                            <label class="form-label fw-semibold">Nomor Registrasi</label>
                            <div class="input-group input-group-lg">
                                <input type="text" name="no_registrasi" 
                                       class="form-control @error('no_registrasi') is-invalid @enderror" 
                                       placeholder="Contoh: REG202411070001" 
                                       value="{{ request('no_registrasi') }}" required>
                                <button class="btn btn-hero px-4" type="submit">
                                    <i class="bi bi-search"></i> Cek
                                </button>
                                @error('no_registrasi')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="small text-muted mt-2">
                                <i class="bi bi-info-circle"></i>
                                Nomor registrasi Anda terima saat mendaftar online
                            </div>
                        </form>
                    </div>
                </div>

                {{-- HASIL PENCARIAN --}}
                @isset($registration)
                    @if($registration)
                        <div class="card border-0 shadow-lg rounded-4 overflow-hidden">

                            {{-- HEADER: NOMOR ANTRIAN BESAR --}}
                            <div class="p-4 text-white" 
                                 style="background: linear-gradient(135deg, #0ea5e9, #6366f1);">
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <div>
                                        <div class="small opacity-75">Nomor Antrian</div>
                                        <div class="display-3 fw-bold" style="line-height: 1;">
                                            {{ $registration->antrian_number }}
                                        </div>
                                    </div>
                                    <span class="badge bg-white text-dark fs-6">
                                        {{ $registration->status_label }}
                                    </span>
                                </div>
                            </div>

                            {{-- BODY: DETAIL --}}
                            <div class="card-body p-4">
                                <table class="table table-sm mb-0">
                                    <tr>
                                        <th width="160" class="text-muted small">No. Registrasi</th>
                                        <td><code>{{ $registration->no_registrasi }}</code></td>
                                    </tr>
                                    <tr>
                                        <th class="text-muted small">Pasien</th>
                                        <td class="fw-semibold">{{ $registration->patient->nama_lengkap }}</td>
                                    </tr>
                                    <tr>
                                        <th class="text-muted small">No. RM</th>
                                        <td>{{ $registration->patient->no_rm }}</td>
                                    </tr>
                                    <tr>
                                        <th class="text-muted small">Dokter</th>
                                        <td>{{ $registration->doctor->user->name ?? '-' }}</td>
                                    </tr>
                                    <tr>
                                        <th class="text-muted small">Poliklinik</th>
                                        <td>{{ $registration->poliklinik->nama ?? '-' }}</td>
                                    </tr>
                                    <tr>
                                        <th class="text-muted small">Tanggal Kunjungan</th>
                                        <td>{{ $registration->tanggal_kunjungan->format('d F Y') }}</td>
                                    </tr>
                                    <tr>
                                        <th class="text-muted small">Keluhan</th>
                                        <td>{{ $registration->keluhan }}</td>
                                    </tr>
                                </table>

                                {{-- STATUS MESSAGE --}}
                                @if($registration->status === 'menunggu')
                                    <div class="alert alert-warning mt-3 mb-0 small">
                                        <i class="bi bi-hourglass-split me-1"></i>
                                        <strong>Mohon menunggu.</strong> Anda akan segera dipanggil.
                                    </div>
                                @elseif($registration->status === 'dipanggil')
                                    <div class="alert alert-success mt-3 mb-0 small">
                                        <i class="bi bi-megaphone-fill me-1"></i>
                                        <strong>Anda sedang dipanggil!</strong> Segera menuju ruang periksa.
                                    </div>
                                @elseif($registration->status === 'diperiksa')
                                    <div class="alert alert-info mt-3 mb-0 small">
                                        <i class="bi bi-clipboard-pulse me-1"></i>
                                        Anda sedang diperiksa oleh dokter.
                                    </div>
                                @elseif($registration->status === 'selesai')
                                    <div class="alert alert-success mt-3 mb-0 small">
                                        <i class="bi bi-check-circle me-1"></i>
                                        Kunjungan selesai. Terima kasih!
                                    </div>
                                @elseif($registration->status === 'batal')
                                    <div class="alert alert-danger mt-3 mb-0 small">
                                        <i class="bi bi-x-circle me-1"></i>
                                        Registrasi dibatalkan.
                                    </div>
                                @endif
                            </div>

                            {{-- FOOTER: REFRESH --}}
                            <div class="card-footer bg-light text-center py-2">
                                <button onclick="location.reload()" class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-arrow-clockwise me-1"></i> Refresh Status
                                </button>
                                <a href="{{ route('public.antrian') }}" class="btn btn-sm btn-outline-secondary">
                                    Cari Nomor Lain
                                </a>
                            </div>
                        </div>
                    @else
                        {{-- NOT FOUND --}}
                        <div class="alert alert-danger d-flex align-items-center gap-2">
                            <i class="bi bi-exclamation-triangle-fill fs-4"></i>
                            <div>
                                <strong>Nomor registrasi tidak ditemukan.</strong>
                                <div class="small">Silakan periksa kembali nomor registrasi Anda.</div>
                            </div>
                        </div>
                    @endif
                @endisset

            </div>
        </div>
    </div>
</section>

@endsection

@push('scripts')
<script>
    // Auto-refresh setiap 15 detik jika ada hasil (untuk update status)
    @if(isset($registration) && $registration && in_array($registration->status, ['menunggu', 'dipanggil']))
        setTimeout(() => location.reload(), 15000);
    @endif
</script>
@endpush