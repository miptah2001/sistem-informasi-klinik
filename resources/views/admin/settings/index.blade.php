@extends('layouts.admin')

@section('title', 'Pengaturan')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item active">Pengaturan</li>
@endsection

@section('content')

<x-page-header title="Pengaturan Klinik" subtitle="Konfigurasi sistem dan informasi klinik" />

<form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data">
    @csrf @method('PUT')

    <div class="row g-3">
        {{-- SIDEBAR TABS --}}
        <div class="col-lg-3">
            <div class="card">
                <div class="card-body p-2">
                    <div class="nav flex-column nav-pills" role="tablist">
                        @foreach($settings as $group => $items)
                            <button class="nav-link text-start {{ $loop->first ? 'active' : '' }}" 
                                    data-bs-toggle="pill" data-bs-target="#tab-{{ $group }}" type="button">
                                <i class="bi bi-{{ $group === 'umum' ? 'info-circle' : ($group === 'operasional' ? 'clock' : ($group === 'keuangan' ? 'cash-coin' : 'gear')) }} me-2"></i>
                                {{ ucfirst($group) }}
                            </button>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        {{-- CONTENT --}}
        <div class="col-lg-9">
            <div class="card">
                <div class="card-body">
                    <div class="tab-content">
                        @foreach($settings as $group => $items)
                            <div class="tab-pane fade {{ $loop->first ? 'show active' : '' }}" id="tab-{{ $group }}">
                                <h6 class="fw-bold mb-3 pb-2 border-bottom">
                                    {{ ucfirst($group) }}
                                </h6>

                                @foreach($items as $setting)
                                    <div class="mb-3">
                                        <label class="form-label fw-semibold">
                                            {{ $setting->label ?? $setting->key }}
                                        </label>

                                        @if($setting->key === 'clinic_logo')
                                            {{-- LOGO UPLOAD --}}
                                            <div class="d-flex align-items-center gap-3">
                                                @if($setting->value)
                                                    <img src="{{ asset('storage/'.$setting->value) }}" 
                                                         class="rounded" style="max-height: 80px;" alt="Logo">
                                                @else
                                                    <div class="bg-light rounded d-flex align-items-center justify-content-center" 
                                                         style="width: 80px; height: 80px;">
                                                        <i class="bi bi-image text-muted fs-2"></i>
                                                    </div>
                                                @endif
                                                <div class="flex-grow-1">
                                                    <input type="file" name="logo" class="form-control" accept="image/*">
                                                    <div class="small text-muted mt-1">JPG/PNG, max 2MB</div>
                                                </div>
                                            </div>
                                        @elseif($setting->type === 'text')
                                            <textarea name="{{ $setting->key }}" rows="3" class="form-control">{{ $setting->value }}</textarea>
                                        @elseif($setting->type === 'boolean')
                                            <div class="form-check form-switch">
                                                <input type="checkbox" name="{{ $setting->key }}" value="1" 
                                                       class="form-check-input" id="chk-{{ $setting->key }}"
                                                       {{ $setting->value ? 'checked' : '' }}>
                                                <label class="form-check-label" for="chk-{{ $setting->key }}">
                                                    {{ $setting->value ? 'Aktif' : 'Nonaktif' }}
                                                </label>
                                            </div>
                                        @elseif($setting->type === 'number')
                                            <input type="number" name="{{ $setting->key }}" class="form-control" 
                                                   value="{{ $setting->value }}">
                                        @elseif($setting->type === 'email')
                                            <input type="email" name="{{ $setting->key }}" class="form-control" 
                                                   value="{{ $setting->value }}">
                                        @else
                                            <input type="text" name="{{ $setting->key }}" class="form-control" 
                                                   value="{{ $setting->value }}">
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        @endforeach
                    </div>

                    <hr>
                    <button type="submit" class="btn btn-primary" style="background-color: #00BFA6; border-color: #00BFA6;">
                        <i class="bi bi-save me-1"></i> Simpan Pengaturan
                    </button>
                </div>
            </div>
        </div>
    </div>
</form>

@endsection