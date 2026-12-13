@extends('layouts.admin')

@section('title', 'Registrasi Baru')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.registrations.index') }}">Registrasi</a></li>
    <li class="breadcrumb-item active">Baru</li>
@endsection

@section('content')

<x-page-header title="Registrasi Pasien Baru" subtitle="Nomor antrian otomatis di-generate" />

<div class="row">
    <div class="col-lg-9">
        <div class="card">
            <div class="card-body">
                <form action="{{ route('admin.registrations.store') }}" method="POST">
                    @csrf

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Pasien <span class="text-danger">*</span></label>
                            <select name="patient_id" class="form-select select2" required>
                                <option value="">-- Cari Pasien --</option>
                                @foreach($patients as $p)
                                    <option value="{{ $p->id }}" {{ old('patient_id') == $p->id ? 'selected' : '' }}>
                                        {{ $p->nama_lengkap }} ({{ $p->no_rm }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Tanggal Kunjungan <span class="text-danger">*</span></label>
                            <input type="date" name="tanggal_kunjungan" class="form-control" 
                                   value="{{ old('tanggal_kunjungan', today()->toDateString()) }}" 
                                   min="{{ today()->toDateString() }}" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Poliklinik <span class="text-danger">*</span></label>
                            <select name="poliklinik_id" id="poliSelect" class="form-select" required>
                                <option value="">-- Pilih Poli --</option>
                                @foreach($poliklinik as $p)
                                    <option value="{{ $p->id }}" {{ old('poliklinik_id') == $p->id ? 'selected' : '' }}>
                                        {{ $p->nama }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Dokter <span class="text-danger">*</span></label>
                            <select name="doctor_id" id="doctorSelect" class="form-select" required>
                                <option value="">-- Pilih Dokter --</option>
                                @foreach($doctors as $d)
                                    <option value="{{ $d->id }}" 
                                            data-poli="{{ $d->poliklinik_id }}"
                                            {{ old('doctor_id') == $d->id ? 'selected' : '' }}>
                                        {{ $d->user->name }} - {{ $d->spesialisasi }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Jadwal</label>
                            <select name="jadwal_id" class="form-select">
                                <option value="">-- Opsional --</option>
                            </select>
                            <div class="small text-muted">Pilih dokter dulu untuk melihat jadwal</div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Jenis Pasien <span class="text-danger">*</span></label>
                            <select name="jenis_pasien" class="form-select" required>
                                <option value="umum" {{ old('jenis_pasien') == 'umum' ? 'selected' : '' }}>Umum</option>
                                <option value="bpjs" {{ old('jenis_pasien') == 'bpjs' ? 'selected' : '' }}>BPJS</option>
                                <option value="asuransi" {{ old('jenis_pasien') == 'asuransi' ? 'selected' : '' }}>Asuransi</option>
                            </select>
                        </div>

                        <div class="col-12">
                            <label class="form-label fw-semibold">Keluhan <span class="text-danger">*</span></label>
                            <textarea name="keluhan" rows="3" class="form-control" 
                                      placeholder="Deskripsikan keluhan pasien..." required>{{ old('keluhan') }}</textarea>
                        </div>
                    </div>

                    <div class="mt-4 d-flex gap-2">
                        <button type="submit" class="btn btn-primary" style="background-color: #00BFA6; border-color: #00BFA6;">
                            <i class="bi bi-save me-1"></i> Daftar & Generate Antrian
                        </button>
                        <a href="{{ route('admin.registrations.index') }}" class="btn btn-outline-secondary">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
    $(document).ready(() => {
        $('.select2').select2({ theme: 'bootstrap-5', placeholder: '-- Cari Pasien --' });

        // Auto-select poli berdasarkan dokter
        $('#doctorSelect').on('change', function() {
            const poliId = $(this).find(':selected').data('poli');
            if (poliId) $('#poliSelect').val(poliId);

            // Load jadwal
            const doctorId = $(this).val();
            if (!doctorId) return;

            $.get(`/admin/jadwal?doctor_id=${doctorId}`, function(html) {
                // Skip - simple version
            });
        });
    });
</script>
@endpush