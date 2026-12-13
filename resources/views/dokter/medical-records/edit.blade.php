@extends('layouts.admin')

@section('title', 'Edit Rekam Medis')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dokter.antrian') }}">Antrian</a></li>
    <li class="breadcrumb-item active">Edit RM — {{ $registration->patient->nama_lengkap }}</li>
@endsection

@section('content')

<x-page-header 
    title="Rekam Medis — {{ $registration->patient->nama_lengkap }}"
    subtitle="No. RM: {{ $registration->patient->no_rm }} · Antrian #{{ $registration->antrian_number }}">
    <x-slot:actions>
        <a href="{{ route('dokter.medical-records.print', $record) }}" class="btn btn-outline-danger" target="_blank">
            <i class="bi bi-file-pdf me-1"></i> Cetak RM
        </a>
        <a href="{{ route('dokter.medical-records.surat-sakit', $record) }}" class="btn btn-outline-primary" target="_blank">
            <i class="bi bi-file-medical me-1"></i> Surat Sakit
        </a>
        <a href="{{ route('dokter.medical-records.surat-sehat', $record) }}" class="btn btn-outline-success" target="_blank">
            <i class="bi bi-heart-pulse me-1"></i> Surat Sehat
        </a>
    </x-slot:actions>
</x-page-header>

<div class="row g-3">
    {{-- FORM RM --}}
    <div class="col-lg-7">
        <div class="card">
            <div class="card-body">
                <h6 class="fw-bold mb-3">Edit Rekam Medis</h6>
                <form action="{{ route('dokter.medical-records.update', $registration) }}" method="POST">
                    @csrf @method('PUT')

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Keluhan Utama</label>
                        <textarea name="keluhan_utama" rows="2" class="form-control" required>{{ old('keluhan_utama', $record->keluhan_utama) }}</textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Riwayat Penyakit</label>
                        <textarea name="riwayat_penyakit" rows="2" class="form-control">{{ old('riwayat_penyakit', $record->riwayat_penyakit) }}</textarea>
                    </div>

                    <h6 class="fw-bold mt-4 mb-3 small text-muted">TANDA VITAL</h6>
                    <div class="row g-2">
                        <div class="col-md-4">
                            <label class="small">Tekanan Darah</label>
                            <input type="text" name="tekanan_darah" class="form-control form-control-sm" value="{{ old('tekanan_darah', $record->tekanan_darah) }}">
                        </div>
                        <div class="col-md-4">
                            <label class="small">Suhu (°C)</label>
                            <input type="number" step="0.1" name="suhu" class="form-control form-control-sm" value="{{ old('suhu', $record->suhu) }}">
                        </div>
                        <div class="col-md-4">
                            <label class="small">Nadi</label>
                            <input type="number" name="nadi" class="form-control form-control-sm" value="{{ old('nadi', $record->nadi) }}">
                        </div>
                        <div class="col-md-4">
                            <label class="small">BB (kg)</label>
                            <input type="number" step="0.1" name="berat_badan" class="form-control form-control-sm" value="{{ old('berat_badan', $record->berat_badan) }}">
                        </div>
                        <div class="col-md-4">
                            <label class="small">TB (cm)</label>
                            <input type="number" step="0.1" name="tinggi_badan" class="form-control form-control-sm" value="{{ old('tinggi_badan', $record->tinggi_badan) }}">
                        </div>
                        <div class="col-md-4">
                            <label class="small">Pernapasan</label>
                            <input type="number" name="pernapasan" class="form-control form-control-sm" value="{{ old('pernapasan', $record->pernapasan) }}">
                        </div>
                    </div>

                    <div class="mt-3">
                        <label class="form-label fw-semibold">Diagnosa</label>
                        <textarea name="diagnosa" rows="2" class="form-control" required>{{ old('diagnosa', $record->diagnosa) }}</textarea>
                    </div>

                    <div class="row g-2 mt-1">
                        <div class="col-md-6">
                            <label class="small">ICD-10</label>
                            <input type="text" name="icd10_code" class="form-control form-control-sm" value="{{ old('icd10_code', $record->icd10_code) }}">
                        </div>
                    </div>

                    <div class="mt-3">
                        <label class="form-label fw-semibold">Tindakan</label>
                        <textarea name="tindakan" rows="2" class="form-control">{{ old('tindakan', $record->tindakan) }}</textarea>
                    </div>

                    <div class="mt-3">
                        <label class="form-label fw-semibold">Catatan Dokter</label>
                        <textarea name="catatan_dokter" rows="2" class="form-control">{{ old('catatan_dokter', $record->catatan_dokter) }}</textarea>
                    </div>

                    <button type="submit" class="btn btn-primary mt-3 w-100">
                        <i class="bi bi-save me-1"></i> Simpan Perubahan
                    </button>
                </form>
            </div>
        </div>
    </div>

    {{-- RESEP --}}
    <div class="col-lg-5">
        @if($record->prescription)
            {{-- TAMPILAN RESEP --}}
            <div class="card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div>
                            <h6 class="fw-bold mb-0">Resep</h6>
                            <div class="small text-muted">{{ $record->prescription->kode_resep }}</div>
                        </div>
                        <span class="badge bg-{{ $record->prescription->status_badge }}">
                            {{ ucfirst($record->prescription->status) }}
                        </span>
                    </div>

                    @foreach($record->prescription->items as $item)
                        <div class="d-flex justify-content-between border-bottom py-2">
                            <div>
                                <div class="fw-semibold small">{{ $item->medicine->nama }}</div>
                                <div class="text-muted" style="font-size: .75rem;">
                                    {{ $item->jumlah }}x · {{ $item->aturan_pakai }}
                                </div>
                            </div>
                            <div class="text-end small">
                                Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                            </div>
                        </div>
                    @endforeach

                    <div class="d-flex justify-content-between mt-3 fw-bold">
                        <span>Total</span>
                        <span>Rp {{ number_format($record->prescription->total, 0, ',', '.') }}</span>
                    </div>

                    @if($record->prescription->status === 'pending')
                        <div class="mt-3 d-grid gap-2">
                            <a href="{{ route('dokter.prescriptions.edit', $record->prescription) }}" 
                               class="btn btn-sm btn-warning">
                                <i class="bi bi-pencil me-1"></i> Edit Resep
                            </a>
                            <form action="{{ route('dokter.prescriptions.destroy', $record->prescription) }}" method="POST">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger w-100 btn-hapus-resep">
                                    <i class="bi bi-trash me-1"></i> Hapus Resep
                                </button>
                            </form>
                        </div>
                    @endif
                </div>
            </div>
        @else
            {{-- BELUM ADA RESEP --}}
            <div class="card">
                <div class="card-body text-center py-4">
                    <i class="bi bi-prescription2 display-4 text-muted"></i>
                    <h6 class="fw-bold mt-2 mb-1">Belum Ada Resep</h6>
                    <p class="small text-muted mb-3">Buat resep untuk pasien ini</p>
                    <a href="{{ route('dokter.prescriptions.create', $record) }}" class="btn btn-primary">
                        <i class="bi bi-plus-lg me-1"></i> Buat Resep
                    </a>
                </div>
            </div>
        @endif

        {{-- SELESAI --}}
        @if($registration->status === 'diperiksa')
            <div class="card mt-3">
                <div class="card-body">
                    <form action="{{ route('dokter.medical-records.selesai', $registration) }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-success w-100 btn-selesai">
                            <i class="bi bi-check-circle me-1"></i> Tandai Selesai
                        </button>
                    </form>
                </div>
            </div>
        @endif

        {{-- RIWAYAT --}}
        <div class="card mt-3">
            <div class="card-body">
                <a href="{{ route('dokter.patients.history', $record->patient_id) }}" class="btn btn-outline-secondary w-100">
                    <i class="bi bi-clock-history me-1"></i> Lihat Riwayat Pasien
                </a>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
    $('.btn-hapus-resep').on('click', function(e) {
        e.preventDefault();
        const form = $(this).closest('form');
        Swal.fire({
            title: 'Hapus resep?', icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc3545',
            confirmButtonText: 'Ya, Hapus', cancelButtonText: 'Batal',
        }).then(r => { if (r.isConfirmed) form.submit(); });
    });

    $('.btn-selesai').on('click', function(e) {
        e.preventDefault();
        const form = $(this).closest('form');
        Swal.fire({
            title: 'Tandai selesai?',
            text: 'Pasien akan masuk ke status Selesai & siap dibayar.',
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Ya', cancelButtonText: 'Batal',
        }).then(r => { if (r.isConfirmed) form.submit(); });
    });
</script>
@endpush