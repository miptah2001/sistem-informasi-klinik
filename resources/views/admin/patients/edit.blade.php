@extends('layouts.admin')

@section('title', 'Edit Pasien')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.patients.index') }}">Pasien</a></li>
    <li class="breadcrumb-item"><a href="{{ route('admin.patients.show', $patient) }}">{{ $patient->nama_lengkap }}</a></li>
    <li class="breadcrumb-item active">Edit</li>
@endsection

@section('content')

<x-page-header 
    title="Edit Pasien"
    subtitle="No. RM: {{ $patient->no_rm }}" />

<form action="{{ route('admin.patients.update', $patient) }}" method="POST" enctype="multipart/form-data">
    @csrf @method('PUT')
    <div class="row g-3">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-body">
                    <h6 class="fw-bold mb-3">Data Identitas</h6>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">NIK <span class="text-danger">*</span></label>
                            <input type="text" name="nik" 
                                   class="form-control @error('nik') is-invalid @enderror"
                                   value="{{ old('nik', $patient->nik) }}" maxlength="16" required>
                            @error('nik')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Nama Lengkap <span class="text-danger">*</span></label>
                            <input type="text" name="nama_lengkap" 
                                   class="form-control @error('nama_lengkap') is-invalid @enderror"
                                   value="{{ old('nama_lengkap', $patient->nama_lengkap) }}" required>
                            @error('nama_lengkap')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Tempat Lahir <span class="text-danger">*</span></label>
                            <input type="text" name="tempat_lahir" 
                                   class="form-control"
                                   value="{{ old('tempat_lahir', $patient->tempat_lahir) }}" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Tanggal Lahir <span class="text-danger">*</span></label>
                            <input type="date" name="tanggal_lahir" 
                                   class="form-control"
                                   value="{{ old('tanggal_lahir', $patient->tanggal_lahir?->format('Y-m-d')) }}" required>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Jenis Kelamin <span class="text-danger">*</span></label>
                            <select name="jenis_kelamin" class="form-select" required>
                                <option value="L" {{ old('jenis_kelamin', $patient->jenis_kelamin) == 'L' ? 'selected' : '' }}>Laki-laki</option>
                                <option value="P" {{ old('jenis_kelamin', $patient->jenis_kelamin) == 'P' ? 'selected' : '' }}>Perempuan</option>
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Golongan Darah <span class="text-danger">*</span></label>
                            <select name="golongan_darah" class="form-select" required>
                                @foreach(['A', 'B', 'AB', 'O', '-'] as $g)
                                    <option value="{{ $g }}" {{ old('golongan_darah', $patient->golongan_darah) == $g ? 'selected' : '' }}>
                                        {{ $g === '-' ? 'Tidak Tahu' : $g }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Agama</label>
                            <select name="agama" class="form-select">
                                <option value="">-- Pilih --</option>
                                @foreach(['Islam', 'Kristen', 'Katolik', 'Hindu', 'Buddha', 'Konghucu'] as $a)
                                    <option value="{{ $a }}" {{ old('agama', $patient->agama) == $a ? 'selected' : '' }}>{{ $a }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-12">
                            <label class="form-label fw-semibold">Alamat <span class="text-danger">*</span></label>
                            <textarea name="alamat" rows="2" class="form-control" required>{{ old('alamat', $patient->alamat) }}</textarea>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">No. Telepon <span class="text-danger">*</span></label>
                            <input type="text" name="no_telp" class="form-control"
                                   value="{{ old('no_telp', $patient->no_telp) }}" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Email</label>
                            <input type="email" name="email" class="form-control"
                                   value="{{ old('email', $patient->email) }}">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Pekerjaan</label>
                            <input type="text" name="pekerjaan" class="form-control"
                                   value="{{ old('pekerjaan', $patient->pekerjaan) }}">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Status Pernikahan</label>
                            <select name="status_pernikahan" class="form-select">
                                <option value="belum_menikah" {{ old('status_pernikahan', $patient->status_pernikahan) == 'belum_menikah' ? 'selected' : '' }}>Belum Menikah</option>
                                <option value="menikah" {{ old('status_pernikahan', $patient->status_pernikahan) == 'menikah' ? 'selected' : '' }}>Menikah</option>
                                <option value="cerai" {{ old('status_pernikahan', $patient->status_pernikahan) == 'cerai' ? 'selected' : '' }}>Cerai</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card mt-3">
                <div class="card-body">
                    <h6 class="fw-bold mb-3">Data Medis & Penanggung Jawab</h6>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Nama PJ</label>
                            <input type="text" name="nama_penanggung_jawab" class="form-control"
                                   value="{{ old('nama_penanggung_jawab', $patient->nama_penanggung_jawab) }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">No. Telp PJ</label>
                            <input type="text" name="no_telp_penanggung_jawab" class="form-control"
                                   value="{{ old('no_telp_penanggung_jawab', $patient->no_telp_penanggung_jawab) }}">
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold">Alergi</label>
                            <textarea name="alergi" rows="2" class="form-control">{{ old('alergi', $patient->alergi) }}</textarea>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold">Riwayat Penyakit</label>
                            <textarea name="riwayat_penyakit" rows="2" class="form-control">{{ old('riwayat_penyakit', $patient->riwayat_penyakit) }}</textarea>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card">
                <div class="card-body">
                    <h6 class="fw-bold mb-3">Foto Pasien</h6>
                    <div class="text-center mb-3">
                        <img id="photoPreview" src="{{ $patient->photo_url }}"
                             class="rounded-circle" width="150" height="150"
                             style="object-fit: cover;">
                    </div>
                    <input type="file" name="photo" class="form-control"
                           accept="image/*" id="photoInput">
                    <div class="small text-muted mt-1">Kosongkan jika tidak ganti foto</div>
                </div>
            </div>

            <div class="card mt-3">
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary" style="background-color: #00BFA6; border-color: #00BFA6;">
                            <i class="bi bi-save me-1"></i> Simpan Perubahan
                        </button>
                        <a href="{{ route('admin.patients.show', $patient) }}" class="btn btn-outline-secondary">Batal</a>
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