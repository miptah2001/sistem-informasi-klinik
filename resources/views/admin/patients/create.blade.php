@extends('layouts.admin')

@section('title', 'Tambah Pasien')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.patients.index') }}">Pasien</a></li>
    <li class="breadcrumb-item active">Tambah</li>
@endsection

@section('content')

<x-page-header 
    title="Tambah Pasien Baru"
    subtitle="No. RM akan otomatis di-generate saat disimpan" />

<form action="{{ route('admin.patients.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <div class="row g-3">
        {{-- KOLOM KIRI --}}
        <div class="col-lg-8">
            <div class="card">
                <div class="card-body">
                    <h6 class="fw-bold mb-3">
                        <i class="bi bi-person-badge me-1"></i> Data Identitas
                    </h6>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">NIK <span class="text-danger">*</span></label>
                            <input type="text" name="nik" 
                                   class="form-control @error('nik') is-invalid @enderror"
                                   value="{{ old('nik') }}" maxlength="16" 
                                   placeholder="16 digit angka" required>
                            @error('nik')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Nama Lengkap <span class="text-danger">*</span></label>
                            <input type="text" name="nama_lengkap" 
                                   class="form-control @error('nama_lengkap') is-invalid @enderror"
                                   value="{{ old('nama_lengkap') }}" required>
                            @error('nama_lengkap')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Tempat Lahir <span class="text-danger">*</span></label>
                            <input type="text" name="tempat_lahir" 
                                   class="form-control @error('tempat_lahir') is-invalid @enderror"
                                   value="{{ old('tempat_lahir') }}" required>
                            @error('tempat_lahir')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Tanggal Lahir <span class="text-danger">*</span></label>
                            <input type="date" name="tanggal_lahir" 
                                   class="form-control @error('tanggal_lahir') is-invalid @enderror"
                                   value="{{ old('tanggal_lahir') }}" 
                                   max="{{ now()->toDateString() }}" required>
                            @error('tanggal_lahir')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Jenis Kelamin <span class="text-danger">*</span></label>
                            <select name="jenis_kelamin" 
                                    class="form-select @error('jenis_kelamin') is-invalid @enderror" required>
                                <option value="">-- Pilih --</option>
                                <option value="L" {{ old('jenis_kelamin') == 'L' ? 'selected' : '' }}>Laki-laki</option>
                                <option value="P" {{ old('jenis_kelamin') == 'P' ? 'selected' : '' }}>Perempuan</option>
                            </select>
                            @error('jenis_kelamin')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Golongan Darah <span class="text-danger">*</span></label>
                            <select name="golongan_darah" 
                                    class="form-select @error('golongan_darah') is-invalid @enderror" required>
                                <option value="">-- Pilih --</option>
                                @foreach(['A', 'B', 'AB', 'O', '-'] as $g)
                                    <option value="{{ $g }}" {{ old('golongan_darah') == $g ? 'selected' : '' }}>
                                        {{ $g === '-' ? 'Tidak Tahu' : $g }}
                                    </option>
                                @endforeach
                            </select>
                            @error('golongan_darah')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Agama</label>
                            <select name="agama" class="form-select">
                                <option value="">-- Pilih --</option>
                                @foreach(['Islam', 'Kristen', 'Katolik', 'Hindu', 'Buddha', 'Konghucu'] as $a)
                                    <option value="{{ $a }}" {{ old('agama') == $a ? 'selected' : '' }}>{{ $a }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-12">
                            <label class="form-label fw-semibold">Alamat Lengkap <span class="text-danger">*</span></label>
                            <textarea name="alamat" rows="2" 
                                      class="form-control @error('alamat') is-invalid @enderror" required>{{ old('alamat') }}</textarea>
                            @error('alamat')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">No. Telepon <span class="text-danger">*</span></label>
                            <input type="text" name="no_telp" 
                                   class="form-control @error('no_telp') is-invalid @enderror"
                                   value="{{ old('no_telp') }}" placeholder="08xxxxxxxxxx" required>
                            @error('no_telp')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Email</label>
                            <input type="email" name="email" 
                                   class="form-control @error('email') is-invalid @enderror"
                                   value="{{ old('email') }}">
                            @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Pekerjaan</label>
                            <input type="text" name="pekerjaan" class="form-control"
                                   value="{{ old('pekerjaan') }}">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Status Pernikahan</label>
                            <select name="status_pernikahan" class="form-select">
                                <option value="belum_menikah" {{ old('status_pernikahan', 'belum_menikah') == 'belum_menikah' ? 'selected' : '' }}>Belum Menikah</option>
                                <option value="menikah" {{ old('status_pernikahan') == 'menikah' ? 'selected' : '' }}>Menikah</option>
                                <option value="cerai" {{ old('status_pernikahan') == 'cerai' ? 'selected' : '' }}>Cerai</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            {{-- PENANGGUNG JAWAB & RIWAYAT --}}
            <div class="card mt-3">
                <div class="card-body">
                    <h6 class="fw-bold mb-3">
                        <i class="bi bi-heart-pulse me-1"></i> Data Medis & Penanggung Jawab
                    </h6>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Nama Penanggung Jawab</label>
                            <input type="text" name="nama_penanggung_jawab" class="form-control"
                                   value="{{ old('nama_penanggung_jawab') }}">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">No. Telp Penanggung Jawab</label>
                            <input type="text" name="no_telp_penanggung_jawab" class="form-control"
                                   value="{{ old('no_telp_penanggung_jawab') }}">
                        </div>

                        <div class="col-12">
                            <label class="form-label fw-semibold">
                                <i class="bi bi-exclamation-triangle text-warning"></i> Alergi
                            </label>
                            <textarea name="alergi" rows="2" class="form-control"
                                      placeholder="Contoh: Seafood, Penisilin, Debu...">{{ old('alergi') }}</textarea>
                        </div>

                        <div class="col-12">
                            <label class="form-label fw-semibold">
                                <i class="bi bi-clipboard-pulse text-info"></i> Riwayat Penyakit
                            </label>
                            <textarea name="riwayat_penyakit" rows="2" class="form-control"
                                      placeholder="Contoh: Hipertensi, Diabetes...">{{ old('riwayat_penyakit') }}</textarea>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- KOLOM KANAN (FOTO) --}}
        <div class="col-lg-4">
            <div class="card">
                <div class="card-body">
                    <h6 class="fw-bold mb-3">Foto Pasien</h6>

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
                            <i class="bi bi-save me-1"></i> Simpan Pasien
                        </button>
                        <a href="{{ route('admin.patients.index') }}" class="btn btn-outline-secondary">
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