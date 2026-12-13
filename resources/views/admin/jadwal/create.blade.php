@extends('layouts.admin')

@section('title', 'Tambah Jadwal')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.jadwal.index') }}">Jadwal</a></li>
    <li class="breadcrumb-item active">Tambah</li>
@endsection

@section('content')

<x-page-header title="Tambah Jadwal Dokter" />

<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-body">
                <form action="{{ route('admin.jadwal.store') }}" method="POST">
                    @csrf

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Dokter <span class="text-danger">*</span></label>
                            <select name="doctor_id" id="doctorSelect" class="form-select" required>
                                <option value="">-- Pilih Dokter --</option>
                                @foreach($doctors as $d)
                                    <option value="{{ $d->id }}" 
                                            data-poli="{{ $d->poliklinik_id }}"
                                            {{ old('doctor_id') == $d->id ? 'selected' : '' }}>
                                        {{ $d->user->name }} ({{ $d->spesialisasi }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Poliklinik <span class="text-danger">*</span></label>
                            <select name="poliklinik_id" id="poliSelect" class="form-select" required>
                                <option value="">-- Pilih Poliklinik --</option>
                                @foreach($poliklinik as $p)
                                    <option value="{{ $p->id }}" {{ old('poliklinik_id') == $p->id ? 'selected' : '' }}>
                                        {{ $p->nama }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Hari <span class="text-danger">*</span></label>
                            <select name="hari" class="form-select" required>
                                <option value="">-- Pilih --</option>
                                @foreach(['senin','selasa','rabu','kamis','jumat','sabtu','minggu'] as $h)
                                    <option value="{{ $h }}" {{ old('hari') == $h ? 'selected' : '' }}>{{ ucfirst($h) }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Jam Mulai <span class="text-danger">*</span></label>
                            <input type="time" name="jam_mulai" class="form-control" 
                                   value="{{ old('jam_mulai', '08:00') }}" required>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Jam Selesai <span class="text-danger">*</span></label>
                            <input type="time" name="jam_selesai" class="form-control" 
                                   value="{{ old('jam_selesai', '12:00') }}" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Kuota Pasien <span class="text-danger">*</span></label>
                            <input type="number" name="kuota" class="form-control" 
                                   value="{{ old('kuota', 20) }}" min="1" max="200" required>
                        </div>

                        <div class="col-md-6 d-flex align-items-end">
                            <div class="form-check form-switch">
                                <input type="checkbox" name="is_active" value="1" class="form-check-input" 
                                       id="isActive" {{ old('is_active', true) ? 'checked' : '' }}>
                                <label class="form-check-label" for="isActive">
                                    <strong>Status Aktif</strong>
                                </label>
                            </div>
                        </div>
                    </div>

                    <div class="mt-4 d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save me-1"></i> Simpan
                        </button>
                        <a href="{{ route('admin.jadwal.index') }}" class="btn btn-outline-secondary">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
    // Auto-select poliklinik berdasarkan dokter
    document.getElementById('doctorSelect').addEventListener('change', function() {
        const poliId = this.options[this.selectedIndex].dataset.poli;
        if (poliId) document.getElementById('poliSelect').value = poliId;
    });
</script>
@endpush