@extends('layouts.admin')

@section('title', 'Tambah Poliklinik')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ route('admin.poliklinik.index') }}">Poliklinik</a></li>
    <li class="breadcrumb-item active">Tambah</li>
@endsection

@section('content')

<x-page-header 
    title="Tambah Poliklinik"
    subtitle="Lengkapi data poliklinik baru" />

<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-body">
                <form action="{{ route('admin.poliklinik.store') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nama Poliklinik <span class="text-danger">*</span></label>
                        <input type="text" name="nama" class="form-control @error('nama') is-invalid @enderror"
                               value="{{ old('nama') }}" placeholder="Contoh: Poli Umum" required>
                        @error('nama')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Deskripsi</label>
                        <textarea name="deskripsi" rows="4" 
                                  class="form-control @error('deskripsi') is-invalid @enderror"
                                  placeholder="Deskripsi singkat layanan poliklinik...">{{ old('deskripsi') }}</textarea>
                        @error('deskripsi')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Kepala Poli</label>
                        <select name="kepala_poli_id" class="form-select select2 @error('kepala_poli_id') is-invalid @enderror">
                            <option value="">-- Pilih Dokter --</option>
                            @foreach($doctors as $doc)
                                <option value="{{ $doc->id }}" {{ old('kepala_poli_id') == $doc->id ? 'selected' : '' }}>
                                    {{ $doc->user->name }} ({{ $doc->spesialisasi }})
                                </option>
                            @endforeach
                        </select>
                        @error('kepala_poli_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <div class="form-check form-switch">
                            <input type="checkbox" name="is_active" value="1" class="form-check-input" 
                                   id="isActive" {{ old('is_active', true) ? 'checked' : '' }}>
                            <label class="form-check-label" for="isActive">
                                <strong>Status Aktif</strong>
                                <div class="small text-muted">Poliklinik aktif bisa dipilih saat registrasi</div>
                            </label>
                        </div>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary" style="background-color: #00BFA6; border-color: #00BFA6;">
                            <i class="bi bi-save me-1"></i> Simpan
                        </button>
                        <a href="{{ route('admin.poliklinik.index') }}" class="btn btn-outline-secondary">
                            <i class="bi bi-x-lg me-1"></i> Batal
                        </a>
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
        $('.select2').select2({
            theme: 'bootstrap-5',
            placeholder: '-- Pilih Dokter --',
            allowClear: true,
        });
    });
</script>
@endpush