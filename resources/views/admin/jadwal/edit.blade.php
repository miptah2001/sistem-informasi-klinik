@extends('layouts.admin')

@section('title', 'Edit Jadwal')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.jadwal.index') }}">Jadwal</a></li>
    <li class="breadcrumb-item active">Edit</li>
@endsection

@section('content')

<x-page-header title="Edit Jadwal Dokter" />

<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-body">
                <form action="{{ route('admin.jadwal.update', $jadwal) }}" method="POST">
                    @csrf @method('PUT')

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Dokter</label>
                            <select name="doctor_id" class="form-select" required>
                                @foreach($doctors as $d)
                                    <option value="{{ $d->id }}" {{ old('doctor_id', $jadwal->doctor_id) == $d->id ? 'selected' : '' }}>
                                        {{ $d->user->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Poliklinik</label>
                            <select name="poliklinik_id" class="form-select" required>
                                @foreach($poliklinik as $p)
                                    <option value="{{ $p->id }}" {{ old('poliklinik_id', $jadwal->poliklinik_id) == $p->id ? 'selected' : '' }}>
                                        {{ $p->nama }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Hari</label>
                            <select name="hari" class="form-select" required>
                                @foreach(['senin','selasa','rabu','kamis','jumat','sabtu','minggu'] as $h)
                                    <option value="{{ $h }}" {{ old('hari', $jadwal->hari) == $h ? 'selected' : '' }}>{{ ucfirst($h) }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Jam Mulai</label>
                            <input type="time" name="jam_mulai" class="form-control" 
                                   value="{{ old('jam_mulai', substr($jadwal->jam_mulai, 0, 5)) }}" required>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Jam Selesai</label>
                            <input type="time" name="jam_selesai" class="form-control" 
                                   value="{{ old('jam_selesai', substr($jadwal->jam_selesai, 0, 5)) }}" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Kuota</label>
                            <input type="number" name="kuota" class="form-control" 
                                   value="{{ old('kuota', $jadwal->kuota) }}" min="1" required>
                        </div>

                        <div class="col-md-6 d-flex align-items-end">
                            <div class="form-check form-switch">
                                <input type="checkbox" name="is_active" value="1" class="form-check-input" id="isActive"
                                       {{ old('is_active', $jadwal->is_active) ? 'checked' : '' }}>
                                <label class="form-check-label" for="isActive"><strong>Status Aktif</strong></label>
                            </div>
                        </div>
                    </div>

                    <div class="mt-4 d-flex gap-2">
                        <button type="submit" class="btn btn-primary" style="background-color: #00BFA6; border-color: #00BFA6;"><i class="bi bi-save me-1" style="background-color: #00BFA6; border-color: #00BFA6;"></i> Simpan</button>
                        <a href="{{ route('admin.jadwal.index') }}" class="btn btn-outline-secondary">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection