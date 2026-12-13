@extends('layouts.admin')

@section('title', 'Tambah Dokter')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.doctors.index') }}">Dokter</a></li>
    <li class="breadcrumb-item active">Tambah</li>
@endsection

@section('content')

<x-page-header title="Tambah Dokter" subtitle="Lengkapi data dokter baru" />

<form action="{{ route('admin.doctors.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <div class="row g-3">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-body">
                    <h6 class="fw-bold mb-3">Informasi Akun</h6>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Nama Lengkap <span class="text-danger">*</span></label>
                            <input type="text" name="name" 
                                   class="form-control @error('name') is-invalid @enderror"
                                   value="{{ old('name') }}" required>
                            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Email <span class="text-danger">*</span></label>
                            <input type="email" name="email" 
                                   class="form-control @error('email') is-invalid @enderror"
                                   value="{{ old('email') }}" required>
                            @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Password <span class="text-danger">*</span></label>
                            <input type="password" name="password" 
                                   class="form-control @error('password') is-invalid @enderror"
                                   placeholder="Min. 6 karakter" required>
                            @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">No. Telepon</label>
                            <input type="text" name="phone" 
                                   class="form-control @error('phone') is-invalid @enderror"
                                   value="{{ old('phone') }}">
                            @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>

                    <hr class="my-4">

                    <h6 class="fw-bold mb-3">Data Dokter</h6>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">No. SIP <span class="text-danger">*</span></label>
                            <input type="text" name="sip_number" 
                                   class="form-control @error('sip_number') is-invalid @enderror"
                                   value="{{ old('sip_number') }}" placeholder="SIP-XXX/2024" required>
                            @error('sip_number')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Spesialisasi <span class="text-danger">*</span></label>
                            <input type="text" name="spesialisasi" 
                                   class="form-control @error('spesialisasi') is-invalid @enderror"
                                   value="{{ old('spesialisasi') }}" placeholder="Contoh: Dokter Umum" required>
                            @error('spesialisasi')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Poliklinik <span class="text-danger">*</span></label>
                            <select name="poliklinik_id" 
                                    class="form-select @error('poliklinik_id') is-invalid @enderror" required>
                                <option value="">-- Pilih Poliklinik --</option>
                                @foreach($poliklinik as $p)
                                    <option value="{{ $p->id }}" {{ old('poliklinik_id') == $p->id ? 'selected' : '' }}>
                                        {{ $p->nama }}
                                    </option>
                                @endforeach
                            </select>
                            @error('poliklinik_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Biaya Konsultasi <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text">Rp</span>
                                <input type="number" name="biaya_konsultasi" 
                                       class="form-control @error('biaya_konsultasi') is-invalid @enderror"
                                       value="{{ old('biaya_konsultasi', 0) }}" min="0" required>
                                @error('biaya_konsultasi')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>

                        <div class="col-12">
                            <label class="form-label fw-semibold">Bio / Deskripsi</label>
                            <textarea name="bio" rows="3" 
                                      class="form-control @error('bio') is-invalid @enderror"
                                      placeholder="Pengalaman, pendidikan, dll...">{{ old('bio') }}</textarea>
                            @error('bio')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-12">
                            <div class="form-check form-switch">
                                <input type="checkbox" name="is_active" value="1" 
                                       class="form-check-input" id="isActive"
                                       {{ old('is_active', true) ? 'checked' : '' }}>
                                <label class="form-check-label" for="isActive">
                                    <strong>Status Aktif</strong>
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card">
                <div class="card-body">
                    <h6 class="fw-bold mb-3">Foto Dokter</h6>
                    
                    <div class="text-center mb-3">
                        <img id="photoPreview" 
                             src="https://ui-avatars.com/api/?name=?&background=e2e8f0&color=94a3b8&size=200"
                             class="rounded-circle" width="150" height="150" 
                             style="object-fit: cover;">
                    </div>

                    <input type="file" name="photo" 
                           class="form-control @error('photo') is-invalid @enderror"
                           accept="image/*" id="photoInput">
                    @error('photo')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    <div class="small text-muted mt-1">Format JPG/PNG, max 2MB</div>
                </div>
            </div>

            <div class="card mt-3">
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary" style="background-color: #00BFA6; border-color: #00BFA6;">
                            <i class="bi bi-save me-1"></i> Simpan Dokter
                        </button>
                        <a href="{{ route('admin.doctors.index') }}" class="btn btn-outline-secondary">
                            Batal
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>

@endsection

@push('scripts')
<script>
    // Preview foto saat upload
    document.getElementById('photoInput')?.addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = (ev) => {
                document.getElementById('photoPreview').src = ev.target.result;
            };
            reader.readAsDataURL(file);
        }
    });
</script>
@endpush