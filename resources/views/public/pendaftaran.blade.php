@extends('layouts.public')

@section('title', 'Pendaftaran Online — ' . config('clinic.name'))

@section('content')

<section class="hero" style="padding: 3rem 0;">
    <div class="container">
        <h1 class="mb-2">Pendaftaran Online</h1>
        <p class="lead mb-0">Daftar tanpa antri, hemat waktu Anda</p>
    </div>
</section>

<section class="section">
    <div class="container">
        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif
        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach($errors->all() as $e)
                        <li>{{ $e }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="row justify-content-center">
            <div class="col-lg-8">
                {{-- MODE SWITCH --}}
                <div class="card border-0 shadow-sm rounded-4 mb-4">
                    <div class="card-body p-3">
                        <div class="d-flex gap-2">
                            <button type="button" class="btn btn-hero flex-fill mode-btn active" data-mode="new">
                                <i class="bi bi-person-plus me-1"></i> Pasien Baru
                            </button>
                            <button type="button" class="btn btn-outline-secondary flex-fill mode-btn" data-mode="existing">
                                <i class="bi bi-person-check me-1"></i> Sudah Pernah Daftar
                            </button>
                        </div>
                    </div>
                </div>

                <form action="{{ route('public.pendaftaran.store') }}" method="POST" id="formPendaftaran">
                    @csrf
                    <input type="hidden" name="mode" id="mode" value="new">

                    {{-- DATA PASIEN BARU --}}
                    <div class="card border-0 shadow-sm rounded-4" id="sectionNew">
                        <div class="card-body p-4">
                            <h5 class="fw-bold mb-3"><i class="bi bi-person-badge me-1"></i> Data Diri</h5>

                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Nama Lengkap <span class="text-danger">*</span></label>
                                    <input type="text" name="nama_lengkap" class="form-control" 
                                           value="{{ old('nama_lengkap') }}" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">NIK <span class="text-danger">*</span></label>
                                    <input type="text" name="nik" class="form-control" 
                                           maxlength="16" value="{{ old('nik') }}" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Tempat Lahir <span class="text-danger">*</span></label>
                                    <input type="text" name="tempat_lahir" class="form-control" 
                                           value="{{ old('tempat_lahir') }}" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Tanggal Lahir <span class="text-danger">*</span></label>
                                    <input type="date" name="tanggal_lahir" class="form-control" 
                                           max="{{ today()->toDateString() }}" value="{{ old('tanggal_lahir') }}" required>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-semibold">Jenis Kelamin <span class="text-danger">*</span></label>
                                    <select name="jenis_kelamin" class="form-select" required>
                                        <option value="">-- Pilih --</option>
                                        <option value="L" {{ old('jenis_kelamin') == 'L' ? 'selected' : '' }}>Laki-laki</option>
                                        <option value="P" {{ old('jenis_kelamin') == 'P' ? 'selected' : '' }}>Perempuan</option>
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-semibold">No. Telepon <span class="text-danger">*</span></label>
                                    <input type="text" name="no_telp" class="form-control" 
                                           value="{{ old('no_telp') }}" required>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-semibold">Email</label>
                                    <input type="email" name="email" class="form-control" value="{{ old('email') }}">
                                </div>
                                <div class="col-12">
                                    <label class="form-label fw-semibold">Alamat <span class="text-danger">*</span></label>
                                    <textarea name="alamat" rows="2" class="form-control" required>{{ old('alamat') }}</textarea>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- DATA PASIEN EXISTING --}}
                    <div class="card border-0 shadow-sm rounded-4 d-none" id="sectionExisting">
                        <div class="card-body p-4">
                            <h5 class="fw-bold mb-3"><i class="bi bi-person-check me-1"></i> Pasien Terdaftar</h5>
                            <label class="form-label fw-semibold">No. Rekam Medis <span class="text-danger">*</span></label>
                            <input type="text" name="no_rm" class="form-control form-control-lg" 
                                   placeholder="Contoh: RM000001" value="{{ old('no_rm') }}">
                            <small class="text-muted">Masukkan No. RM yang pernah Anda terima saat mendaftar sebelumnya</small>
                        </div>
                    </div>

                    {{-- PILIHAN DOKTER & KUNJUNGAN --}}
                    <div class="card border-0 shadow-sm rounded-4 mt-3">
                        <div class="card-body p-4">
                            <h5 class="fw-bold mb-3"><i class="bi bi-calendar-check me-1"></i> Jadwal Kunjungan</h5>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Dokter <span class="text-danger">*</span></label>
                                    <select name="doctor_id" class="form-select" required>
                                        <option value="">-- Pilih Dokter --</option>
                                        @foreach($doctors as $d)
                                            <option value="{{ $d->id }}" 
                                                {{ old('doctor_id', $selectedDoctor?->id) == $d->id ? 'selected' : '' }}>
                                                {{ $d->user->name }} — {{ $d->spesialisasi }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Tanggal Kunjungan <span class="text-danger">*</span></label>
                                    <input type="date" name="tanggal_kunjungan" class="form-control" 
                                           min="{{ today()->toDateString() }}" 
                                           value="{{ old('tanggal_kunjungan', today()->toDateString()) }}" required>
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
                                              placeholder="Jelaskan keluhan yang Anda rasakan..." required>{{ old('keluhan') }}</textarea>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="d-grid mt-4">
                        <button type="submit" class="btn btn-hero btn-lg">
                            <i class="bi bi-check-circle me-1"></i> Daftar Sekarang
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>

@endsection

@push('scripts')
<script>
    const modeBtns = document.querySelectorAll('.mode-btn');
    const sectionNew = document.getElementById('sectionNew');
    const sectionExisting = document.getElementById('sectionExisting');
    const modeInput = document.getElementById('mode');

    modeBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            const mode = btn.dataset.mode;
            modeInput.value = mode;
            modeBtns.forEach(b => b.classList.remove('active', 'btn-hero'));
            modeBtns.forEach(b => b.classList.add('btn-outline-secondary'));
            btn.classList.remove('btn-outline-secondary');
            btn.classList.add('active', 'btn-hero');

            if (mode === 'new') {
                sectionNew.classList.remove('d-none');
                sectionExisting.classList.add('d-none');
            } else {
                sectionNew.classList.add('d-none');
                sectionExisting.classList.remove('d-none');
            }
        });
    });
</script>
@endpush