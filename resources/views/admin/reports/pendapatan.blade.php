@extends('layouts.admin')

@section('title', 'Laporan Pendapatan')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item active">Laporan Pendapatan</li>
@endsection

@section('content')

<x-page-header 
    title="Laporan Pendapatan"
    subtitle="Periode {{ \Carbon\Carbon::parse($startDate)->format('d M Y') }} - {{ \Carbon\Carbon::parse($endDate)->format('d M Y') }}">
    <x-slot:actions>
        <a href="{{ route('admin.reports.pendapatan.pdf', request()->all()) }}" class="btn btn-danger" target="_blank">
            <i class="bi bi-file-pdf me-1"></i> PDF
        </a>
    </x-slot:actions>
</x-page-header>

{{-- FILTER --}}
<div class="card mb-3">
    <div class="card-body">
        <form method="GET" class="row g-2">
            <div class="col-md-4">
                <label class="small">Dari</label>
                <input type="date" name="start_date" class="form-control form-control-sm" value="{{ $startDate }}">
            </div>
            <div class="col-md-4">
                <label class="small">Sampai</label>
                <input type="date" name="end_date" class="form-control form-control-sm" value="{{ $endDate }}">
            </div>
            <div class="col-md-4 d-flex align-items-end">
                <button class="btn btn-primary btn-sm w-100">Filter</button>
            </div>
        </form>
    </div>
</div>

{{-- STATS --}}
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <x-stat-card label="Total Transaksi" :value="number_format($stats['total_transaksi'])" icon="receipt" color="primary" />
    </div>
    <div class="col-md-3">
        <x-stat-card label="Total Pendapatan" :value="'Rp ' . number_format($stats['total_pendapatan'], 0, ',', '.')" icon="cash-coin" color="success" />
    </div>
    <div class="col-md-3">
        <x-stat-card label="Total Diskon" :value="'Rp ' . number_format($stats['total_diskon'], 0, ',', '.')" icon="tag" color="warning" />
    </div>
    <div class="col-md-3">
        <x-stat-card label="Rata-rata" :value="'Rp ' . number_format($stats['rata_rata'], 0, ',', '.')" icon="graph-up" color="info" />
    </div>
</div>

<div class="row g-3">
    {{-- HARIAN --}}
    <div class="col-lg-5">
        <div class="card">
            <div class="card-body">
                <h6 class="fw-bold mb-3">Rekap Harian</h6>
                <div class="table-responsive" style="max-height: 500px; overflow-y: auto;">
                    <table class="table table-sm">
                        <thead class="sticky-top bg-white">
                            <tr>
                                <th>Tanggal</th>
                                <th class="text-center">Transaksi</th>
                                <th class="text-end">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($daily as $d)
                                <tr>
                                    <td class="small">{{ $d['tanggal'] }}</td>
                                    <td class="text-center">{{ $d['jumlah_transaksi'] }}</td>
                                    <td class="text-end fw-semibold">Rp {{ number_format($d['total'], 0, ',', '.') }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="3" class="text-center text-muted py-3">Tidak ada data</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    {{-- DETAIL --}}
    <div class="col-lg-7">
        <div class="card">
            <div class="card-body">
                <h6 class="fw-bold mb-3">Detail Transaksi</h6>
                <div class="table-responsive" style="max-height: 500px; overflow-y: auto;">
                    <table class="table table-sm">
                        <thead class="sticky-top bg-white">
                            <tr>
                                <th>Invoice</th>
                                <th>Pasien</th>
                                <th>Metode</th>
                                <th class="text-end">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($payments as $p)
                                <tr>
                                    <td><code class="small">{{ $p->no_invoice }}</code></td>
                                    <td class="small">{{ $p->patient->nama_lengkap }}</td>
                                    <td><span class="badge bg-secondary small">{{ $p->metode_label }}</span></td>
                                    <td class="text-end fw-semibold">Rp {{ number_format($p->total, 0, ',', '.') }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="text-center text-muted py-3">Tidak ada transaksi</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection