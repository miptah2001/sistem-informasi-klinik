@extends('layouts.admin')

@section('title', 'Rekam Medis')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dokter.antrian') }}">Antrian</a></li>
    <li class="breadcrumb-item active">Periksa {{ $patient->nama_lengkap }}</li>
@endsection

@section('content')

<x-page-header 
    title="Pemeriksaan Pasien"
    subtitle="Isi rekam medis sesuai SOAP" />

{{-- INFO PASIEN --}}
<div class="row g-3 mb-4">
    <div class="col-lg-4">
        <div class="card">
            <div class="card-body">
                <div class="d-flex align-items-center gap-3">
                    <img src="{{ $patient->photo_url }}" class="rounded-circle" width="64" height="64" style="object-fit:cover;">
                    <div>
                        <h6 class="fw-bold mb-0">{{ $patient->nama_lengkap }}</h6>
                        <div class="small text-muted">{{ $patient->no_rm }} · {{ $patient->umur }} th</div>
                        <div class="small text-muted">{{ $patient->jenis_kelamin_text }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @if($patient->alergi)
        <div class="col-lg-8">
            <div class="alert alert-danger h-100 mb-0">
                <h6 class="fw-bold mb-1"><i class="bi bi-exclamation-triangle-fill"></i> ALERGI PASIEN</h6>
                <p class="mb-0">{{ $patient->alergi }}</p>
            </div>
        </div>
    @else
        <div class="col-lg-8">
            <div class="alert alert-info h-100 mb-0 d-flex align-items-center">
                <div>
                    <h6 class="fw-bold mb-1">Keluhan Awal (dari Registrasi)</h6>
                    <p class="mb-0">{{ $registration->keluhan }}</p>
                </div>
            </div>
        </div>
    @endif
</div>

<form action="{{ route('dokter.medical-records.store', $registration) }}" method="POST">
    @csrf
    <div class="row g-3">
        <div class="col-lg-8">
            {{-- SOAP: SUBJECTIVE --}}
            <div class="card">
                <div class="card-body">
                    <h6 class="fw-bold mb-3 text-primary">
                        <i class="bi bi-1-circle-fill me-1"></i> S — Subjective (Keluhan & Riwayat)
                    </h6>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Keluhan Utama <span class="text-danger">*</span></label>
                        <textarea name="keluhan_utama" rows="3" 
                                  class="form-control @error('keluhan_utama') is-invalid @enderror" 
                                  required>{{ old('keluhan_utama', $registration->keluhan) }}</textarea>
                        @error('keluhan_utama')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-0">
                        <label class="form-label fw-semibold">Riwayat Penyakit</label>
                        <textarea name="riwayat_penyakit" rows="2" 
                                  class="form-control">{{ old('riwayat_penyakit', $patient->riwayat_penyakit) }}</textarea>
                    </div>
                </div>
            </div>

            {{-- OBJECTIVE --}}
            <div class="card mt-3">
                <div class="card-body">
                    <h6 class="fw-bold mb-3 text-info">
                        <i class="bi bi-2-circle-fill me-1"></i> O — Objective (Tanda Vital)
                    </h6>

                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Tekanan Darah</label>
                            <input type="text" name="tekanan_darah" class="form-control"
                                   value="{{ old('tekanan_darah') }}" placeholder="120/80">
                            <div class="small text-muted">mmHg</div>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Suhu Tubuh</label>
                            <input type="number" step="0.1" name="suhu" class="form-control"
                                   value="{{ old('suhu') }}" placeholder="36.5">
                            <div class="small text-muted">°C (30-45)</div>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Nadi</label>
                            <input type="number" name="nadi" class="form-control"
                                   value="{{ old('nadi') }}" placeholder="80">
                            <div class="small text-muted">bpm</div>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Berat Badan</label>
                            <input type="number" step="0.1" name="berat_badan" id="bb" class="form-control"
                                   value="{{ old('berat_badan') }}" placeholder="60">
                            <div class="small text-muted">kg</div>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Tinggi Badan</label>
                            <input type="number" step="0.1" name="tinggi_badan" id="tb" class="form-control"
                                   value="{{ old('tinggi_badan') }}" placeholder="165">
                            <div class="small text-muted">cm</div>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Pernapasan</label>
                            <input type="number" name="pernapasan" class="form-control"
                                   value="{{ old('pernapasan') }}" placeholder="20">
                            <div class="small text-muted">x/menit</div>
                        </div>
                    </div>

                    <div class="alert alert-light mt-3 mb-0">
                        <strong>IMT:</strong> <span id="imtResult">-</span> 
                        <span id="imtKategori" class="badge bg-secondary ms-2"></span>
                    </div>
                </div>
            </div>

            {{-- ASSESSMENT --}}
            <div class="card mt-3">
                <div class="card-body">
                    <h6 class="fw-bold mb-3 text-warning">
                        <i class="bi bi-3-circle-fill me-1"></i> A — Assessment (Diagnosa)
                    </h6>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Diagnosa <span class="text-danger">*</span></label>
                        <textarea name="diagnosa" rows="2" 
                                  class="form-control @error('diagnosa') is-invalid @enderror" 
                                  placeholder="Contoh: ISPA (Infeksi Saluran Pernapasan Akut)" required>{{ old('diagnosa') }}</textarea>
                        @error('diagnosa')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-0">
                        <label class="form-label fw-semibold">Kode ICD-10</label>
                        <input type="text" name="icd10_code" class="form-control"
                               value="{{ old('icd10_code') }}" placeholder="Contoh: J06.9">
                        <div class="small text-muted">Opsional — untuk laporan penyakit</div>
                    </div>
                </div>
            </div>

            {{-- PLAN --}}
            <div class="card mt-3">
                <div class="card-body">
                    <h6 class="fw-bold mb-3 text-success">
                        <i class="bi bi-4-circle-fill me-1"></i> P — Plan (Rencana)
                    </h6>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Tindakan</label>
                        <textarea name="tindakan" rows="2" class="form-control"
                                  placeholder="Contoh: Nebulizer, Injeksi, dll">{{ old('tindakan') }}</textarea>
                    </div>

                    <div class="mb-0">
                        <label class="form-label fw-semibold">Catatan Dokter</label>
                        <textarea name="catatan_dokter" rows="2" class="form-control"
                                  placeholder="Catatan tambahan untuk pasien">{{ old('catatan_dokter') }}</textarea>
                    </div>
                </div>
            </div>
        </div>

        {{-- SIDEBAR ACTION --}}
        <div class="col-lg-4">
            <div class="card">
                <div class="card-body">
                    <h6 class="fw-bold mb-3">Aksi</h6>
                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save me-1"></i> Simpan Rekam Medis
                        </button>
                        <a href="{{ route('dokter.antrian') }}" class="btn btn-outline-secondary">Batal</a>
                    </div>
                    <hr>
                    <div class="small text-muted">
                        <i class="bi bi-info-circle"></i>
                        Setelah simpan, Anda akan diarahkan ke halaman edit untuk <strong>buat resep</strong> dan <strong>cetak surat</strong>.
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>

@endsection

@push('scripts')
<script>
    // Auto-calculate IMT
    function hitungImt() {
        const bb = parseFloat($('#bb').val()) || 0;
        const tb = parseFloat($('#tb').val()) || 0;
        if (bb > 0 && tb > 0) {
            const imt = bb / ((tb/100) ** 2);
            $('#imtResult').text(imt.toFixed(1));
            
            let kategori = '', warna = '';
            if (imt < 18.5) { kategori = 'Kurus'; warna = 'warning'; }
            else if (imt < 25) { kategori = 'Normal'; warna = 'success'; }
            else if (imt < 30) { kategori = 'Gemuk'; warna = 'warning'; }
            else { kategori = 'Obesitas'; warna = 'danger'; }
            
            $('#imtKategori').text(kategori).attr('class', 'badge bg-' + warna + ' ms-2');
        }
    }
    $('#bb, #tb').on('input', hitungImt);
    hitungImt();
</script>
@endpush