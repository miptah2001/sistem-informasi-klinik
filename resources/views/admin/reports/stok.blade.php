@extends('layouts.admin')

@section('title', 'Laporan Stok Obat')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item active">Laporan Stok</li>
@endsection

@section('content')

<x-page-header 
    title="Laporan Stok Obat"
    subtitle="Total {{ $medicines->count() }} item">
    <x-slot:actions>
        <a href="{{ route('admin.reports.stok.pdf', request()->all()) }}" class="btn btn-danger" target="_blank">
            <i class="bi bi-file-pdf me-1"></i> PDF
        </a>
    </x-slot:actions>
</x-page-header>

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <x-stat-card label="Total Item" :value="number_format($stats['total_item'])" icon="capsule" color="primary" />
    </div>
    <div class="col-md-4">
        <x-stat-card label="Nilai Stok (Beli)" :value="'Rp ' . number_format($stats['total_nilai_stok'], 0, ',', '.')" icon="cash-stack" color="info" />
    </div>
    <div class="col-md-4">
        <x-stat-card label="Nilai Jual" :value="'Rp ' . number_format($stats['total_nilai_jual'], 0, ',', '.')" icon="graph-up" color="success" />
    </div>
</div>

<div class="card mb-3">
    <div class="card-body">
        <form method="GET" class="row g-2">
            <div class="col-md-5">
                <select name="category_id" class="form-select form-select-sm">
                    <option value="">-- Semua Kategori --</option>
                    @foreach($categories as $c)
                        <option value="{{ $c->id }}" {{ request('category_id') == $c->id ? 'selected' : '' }}>{{ $c->nama }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-5">
                <select name="filter" class="form-select form-select-sm">
                    <option value="">-- Semua Status --</option>
                    <option value="menipis" {{ request('filter') == 'menipis' ? 'selected' : '' }}>Stok Menipis</option>
                    <option value="habis" {{ request('filter') == 'habis' ? 'selected' : '' }}>Stok Habis</option>
                    <option value="expired" {{ request('filter') == 'expired' ? 'selected' : '' }}>Expired</option>
                </select>
            </div>
            <div class="col-md-2">
                <button class="btn btn-primary btn-sm w-100">Filter</button>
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
                        <th>Kode</th>
                        <th>Nama Obat</th>
                        <th>Kategori</th>
                        <th>Satuan</th>
                        <th class="text-end">Stok</th>
                        <th class="text-end">Harga Beli</th>
                        <th class="text-end">Harga Jual</th>
                        <th>Expired</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($medicines as $i => $m)
                        <tr>
                            <td>{{ $i + 1 }}</td>
                            <td><code class="small">{{ $m->kode }}</code></td>
                            <td class="small">{{ $m->nama }}</td>
                            <td class="small">{{ $m->category->nama ?? '-' }}</td>
                            <td class="small">{{ $m->satuan }}</td>
                            <td class="text-end">
                                <span class="badge bg-{{ $m->stok_badge }}">{{ $m->stok }}</span>
                            </td>
                            <td class="text-end small">Rp {{ number_format($m->harga_beli, 0, ',', '.') }}</td>
                            <td class="text-end small">Rp {{ number_format($m->harga_jual, 0, ',', '.') }}</td>
                            <td class="small">
                                @if($m->expired_date)
                                    <span class="{{ $m->is_expired ? 'text-danger fw-bold' : ($m->is_expiring_soon ? 'text-warning fw-bold' : '') }}">
                                        {{ $m->expired_date->format('d/m/Y') }}
                                    </span>
                                @else
                                    -
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="9" class="text-center text-muted py-3">Tidak ada data</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@endsection