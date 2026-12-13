@extends('layouts.admin')

@section('title', 'Edit Poliklinik')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.poliklinik.index') }}">Poliklinik</a></li>
    <li class="breadcrumb-item active">Edit</li>
@endsection

@section('content')

<x-page-header 
    title="Edit Poliklinik"
    subtitle="Perbarui data poliklinik" />

<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-body">
                <form action="{{ route('admin.poliklinik.update', $poliklinik) }}" method="POST">
                    @csrf @method('PUT')

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nama Poliklinik <span class="text-danger">*</span></label>
                        <input type="text" name="nama" class="form-control @error('nama') is-invalid @enderror"
                               value="{{ old('nama', $poliklinik->nama) }}" required>
                        @error('nama')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Deskripsi</label>
                        <textarea name="deskripsi" rows="4" 
                                  class="form-control @error('deskripsi') is-invalid @enderror">{{ old('deskripsi', $poliklinik->deskripsi) }}</textarea>
                        @error('deskripsi')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Kepala Poli</label>
                        <select name="kepala_poli_id" class="form-select select2">
                            <option value="">-- Pilih Dokter --</option>
                            @foreach($doctors as $doc)
                                <option value="{{ $doc->id }}" 
                                    {{ old('kepala_poli_id', $poliklinik->kepala_poli_id) == $doc->id ? 'selected' : '' }}>
                                    {{ $doc->user->name }} ({{ $doc->spesialisasi }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-4">
                        <div class="form-check form-switch">
                            <input type="checkbox" name="is_active" value="1" class="form-check-input" id="isActive"
                                   {{ old('is_active', $poliklinik->is_active) ? 'checked' : '' }}>
                            <label class="form-check-label" for="isActive">
                                <strong>Status Aktif</strong>
                            </label>
                        </div>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary" style="background-color: #00BFA6; border-color: #00BFA6;">
                            <i class="bi bi-save me-1"></i> Simpan Perubahan
                        </button>
                        <a href="{{ route('admin.poliklinik.index') }}" class="btn btn-outline-secondary">Batal</a>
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
        $('.select2').select2({ theme: 'bootstrap-5', allowClear: true });
    });
</script>
@endpush