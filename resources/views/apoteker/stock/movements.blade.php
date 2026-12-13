@extends('layouts.admin')

@section('title', 'Riwayat Stock Movement')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('apoteker.stock') }}">Stok Obat</a></li>
    <li class="breadcrumb-item active">Riwayat Movement</li>
@endsection

@section('content')

<x-page-header title="Riwayat Stock Movement" subtitle="Semua pergerakan stok obat">
    <x-slot:actions>
        <a href="{{ route('apoteker.stock') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
    </x-slot:actions>
</x-page-header>

<div class="card mb-3">
    <div class="card-body">
        <form method="GET" class="row g-2">
            <div class="col-md-4">
                <input type="text" name="search" class="form-control" placeholder="Cari nama obat..." value="{{ request('search') }}">
            </div>
            <div class="col-md-3">
                <select name="tipe" class="form-select">
                    <option value="">-- Semua Tipe --</option>
                    <option value="in" {{ request('tipe') == 'in' ? 'selected' : '' }}>Stok Masuk</option>
                    <option value="out" {{ request('tipe') == 'out' ? 'selected' : '' }}>Stok Keluar</option>
                    <option value="adjust" {{ request('tipe') == 'adjust' ? 'selected' : '' }}>Penyesuaian</option>
                </select>
            </div>
            <div class="col-md-2">
                <button class="btn btn-primary w-100">Filter</button>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Obat</th>
                        <th>Tipe</th>
                        <th>Jumlah</th>
                        <th>Stok</th>
                        <th>Keterangan</th>
                        <th>User</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($movements as $mv)
                        <tr>
                            <td class="small">{{ $mv->created_at->format('d/m/Y H:i') }}</td>
                            <td class="small">{{ $mv->medicine->nama }}</td>
                            <td><span class="badge bg-{{ $mv->tipe_badge }}">{{ $mv->tipe_label }}</span></td>
                            <td class="fw-semibold">{{ $mv->jumlah_display }}</td>
                            <td class="small">{{ $mv->stok_sebelum }} → {{ $mv->stok_sesudah }}</td>
                            <td class="small">{{ $mv->keterangan ?? '-' }}</td>
                            <td class="small">{{ $mv->user->name ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center text-muted py-3">Belum ada riwayat</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-3">{{ $movements->links() }}</div>
    </div>
</div>

@endsection