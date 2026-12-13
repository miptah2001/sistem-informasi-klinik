@extends('layouts.admin')

@section('title', 'Laporan Kunjungan')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item active">Laporan Kunjungan</li>
@endsection

@section('content')

<x-page-header 
    title="Laporan Kunjungan"
    subtitle="Total {{ $registrations->count() }} kunjungan">
    <x-slot:actions>
        <a href="{{ route('admin.reports.kunjungan.pdf', request()->all()) }}" class="btn btn-danger" target="_blank">
            <i class="bi bi-file-pdf me-1"></i> PDF
        </a>
        <a href="{{ route('admin.reports.kunjungan.excel', request()->all()) }}" class="btn btn-success">
            <i class="bi bi-file-excel me-1"></i> Excel
        </a>
    </x-slot:actions>
</x-page-header>

{{-- FILTER --}}
<div class="card mb-3">
    <div class="card-body">
        <form method="GET" class="row g-2">
            <div class="col-md-2">
                <label class="small">Dari Tanggal</label>
                <input type="date" name="start_date" class="form-control form-control-sm" 
                       value="{{ $filters['start_date'] }}">
            </div>
            <div class="col-md-2">
                <label class="small">Sampai Tanggal</label>
                <input type="date" name="end_date" class="form-control form-control-sm" 
                       value="{{ $filters['end_date'] }}">
            </div>
            <div class="col-md-2">
                <label class="small">Dokter</label>
                <select name="doctor_id" class="form-select form-select-sm">
                    <option value="">-- Semua --</option>
                    @foreach($doctors as $d)
                        <option value="{{ $d->id }}" {{ $filters['doctor_id'] == $d->id ? 'selected' : '' }}>
                            {{ $d->user->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="small">Poliklinik</label>
                <select name="poliklinik_id" class="form-select form-select-sm">
                    <option value="">-- Semua --</option>
                    @foreach($poliklinik as $p)
                        <option value="{{ $p->id }}" {{ $filters['poliklinik_id'] == $p->id ? 'selected' : '' }}>
                            {{ $p->nama }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="small">Status</label>
                <select name="status" class="form-select form-select-sm">
                    <option value="">-- Semua --</option>
                    @foreach(['menunggu','dipanggil','diperiksa','selesai','batal'] as $s)
                        <option value="{{ $s }}" {{ $filters['status'] == $s ? 'selected' : '' }}>
                            {{ ucfirst($s) }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2 d-flex align-items-end">
                <button type="submit" class="btn btn-primary btn-sm w-100">
                    <i class="bi bi-filter me-1"></i> Filter
                </button>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-sm table-hover">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>No. Registrasi</th>
                        <th>Tanggal</th>
                        <th>Pasien</th>
                        <th>No. RM</th>
                        <th>Dokter</th>
                        <th>Poliklinik</th>
                        <th>Jenis</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($registrations as $i => $r)
                        <tr>
    <td>{{ $i + 1 }}</td>
    <td><code class="small">{{ $r->no_registrasi }}</code></td>
    <td class="small">{{ $r->tanggal_kunjungan->format('d/m/Y') }}</td>
    <!-- PERBAIKAN DI SINI -->
    <td class="small">{{ $r->patient?->nama_lengkap ?? 'Pasien Terhapus' }}</td>
    <td class="small">{{ $r->patient?->no_rm ?? '-' }}</td>
    <!-- SAMPAI SINI -->
    <td class="small">{{ $r->doctor?->user?->name ?? '-' }}</td>
    <td class="small">{{ $r->poliklinik?->nama ?? '-' }}</td>
    ...
                            <td><span class="badge bg-secondary small">{{ strtoupper($r->jenis_pasien) }}</span></td>
                            <td><span class="badge bg-{{ $r->status_badge }} small">{{ $r->status_label }}</span></td>
                        </tr>
                    @empty
                        <tr><td colspan="9" class="text-center py-3 text-muted">Tidak ada data</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@endsection