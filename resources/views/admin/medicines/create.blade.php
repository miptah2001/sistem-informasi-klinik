@extends('layouts.admin')

@section('title', 'Tambah Obat')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.medicines.index') }}">Obat</a></li>
    <li class="breadcrumb-item active">Tambah</li>
@endsection

@section('content')

<x-page-header title="Tambah Obat" subtitle="Kode obat otomatis di-generate" />

<form action="{{ route('admin.medicines.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <div class="row g-3">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-body">
                    <h6 class="fw-bold mb-3">Informasi Obat</h6>
                    <div class="row g-3">
                        <div class="col-md-8">
                            <label class="form-label fw-semibold">Nama Obat <span class="text-danger">*</span></label>
                            <input type="text" name="nama" class="form-control @error('nama') is-invalid @enderror"
                                   value="{{ old('nama') }}" required>
                            @error('nama')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Kategori <span class="text-danger">*</span></label>
                            <select name="category_id" class="form-select @error('category_id') is-invalid @enderror" required>
                                <option value="">-- Pilih --</option>
                                @foreach($categories as $c)
                                    <option value="{{ $c->id }}" {{ old('category_id') == $c->id ? 'selected' : '' }}>{{ $c->nama }}</option>
                                @endforeach
                            </select>
                            @error('category_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        {{-- DROPDOWN SUPPLIER BARU --}}
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Supplier Utama</label>
                            <select name="supplier_id" class="form-select @error('supplier_id') is-invalid @enderror">
                                <option value="">-- Pilih Supplier (Opsional) --</option>
                                @foreach($suppliers as $s)
                                    <option value="{{ $s->id }}" {{ old('supplier_id') == $s->id ? 'selected' : '' }}>{{ $s->nama }}</option>
                                @endforeach
                            </select>
                            @error('supplier_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-3">
                            <label class="form-label fw-semibold">Satuan <span class="text-danger">*</span></label>
                            <input type="text" name="satuan" class="form-control" 
                                   value="{{ old('satuan', 'Tablet') }}" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-semibold">Stok Awal <span class="text-danger">*</span></label>
                            <input type="number" name="stok" class="form-control" 
                                   value="{{ old('stok', 0) }}" min="0" required>
                        </div>
                        
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Stok Minimum <span class="text-danger">*</span></label>
                            <input type="number" name="stok_minimum" class="form-control" 
                                   value="{{ old('stok_minimum', 10) }}" min="0" required>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Harga Beli <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text">Rp</span>
                                <input type="number" name="harga_beli" class="form-control" 
                                       value="{{ old('harga_beli', 0) }}" min="0" required>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Harga Jual <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text">Rp</span>
                                <input type="number" name="harga_jual" class="form-control" 
                                       value="{{ old('harga_jual', 0) }}" min="0" required>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Expired Date</label>
                            <input type="date" name="expired_date" class="form-control" 
                                   value="{{ old('expired_date') }}">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Lokasi Rak</label>
                            <input type="text" name="lokasi_rak" class="form-control" 
                                   value="{{ old('lokasi_rak') }}" placeholder="R1-A">
                        </div>

                        <div class="col-12 mt-4">
                            <div class="form-check form-switch">
                                <input type="checkbox" name="is_active" value="1" class="form-check-input" id="isActive"
                                       {{ old('is_active', true) ? 'checked' : '' }}>
                                <label class="form-check-label" for="isActive"><strong>Status Aktif</strong></label>
                            </div>
                        </div>

                        <div class="col-12">
                            <label class="form-label fw-semibold">Deskripsi</label>
                            <textarea name="deskripsi" rows="2" class="form-control">{{ old('deskripsi') }}</textarea>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card">
                <div class="card-body">
                    <h6 class="fw-bold mb-3">Foto Obat</h6>
                    <div class="text-center mb-3">
                        <img id="photoPreview" src="https://via.placeholder.com/200x200?text=No+Image" 
                             class="img-fluid rounded" style="max-height: 200px;">
                    </div>
                    <input type="file" name="photo" class="form-control" accept="image/*" id="photoInput">
                </div>
            </div>

            <div class="card mt-3">
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary" style="background-color: #00BFA6; border-color: #00BFA6;">
                            <i class="bi bi-save me-1"></i> Simpan
                        </button>
                        <a href="{{ route('admin.medicines.index') }}" class="btn btn-outline-secondary">Batal</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>

@endsection

@push('scripts')
<script>
    document.getElementById('photoInput')?.addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = (ev) => document.getElementById('photoPreview').src = ev.target.result;
            reader.readAsDataURL(file);
        }
    });
</script>
@endpush