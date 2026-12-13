@extends('layouts.admin')

@section('title', 'Stok Obat')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('apoteker.dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item active">Stok Obat</li>
@endsection

@section('content')

<x-page-header title="Stok Obat" subtitle="Kelola stok & movement">
    <x-slot:actions>
        <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#modalStock">
            <i class="bi bi-plus-lg me-1"></i> Stock Movement
        </button>
        <a href="{{ route('apoteker.stock.movements') }}" class="btn btn-outline-primary">
            <i class="bi bi-clock-history me-1"></i> Riwayat
        </a>
    </x-slot:actions>
</x-page-header>

<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <x-stat-card label="Total Obat" :value="$stats['total_obat']" icon="capsule" color="primary" />
    </div>
    <div class="col-6 col-md-3">
        <x-stat-card label="Menipis" :value="$stats['menipis']" icon="exclamation-triangle" color="warning" />
    </div>
    <div class="col-6 col-md-3">
        <x-stat-card label="Habis" :value="$stats['habis']" icon="x-circle" color="danger" />
    </div>
    <div class="col-6 col-md-3">
        <x-stat-card label="Expired" :value="$stats['expired']" icon="calendar-x" color="secondary" />
    </div>
</div>

<div class="card mb-3">
    <div class="card-body">
        <form method="GET" class="row g-2">
            <div class="col-md-5">
                <input type="text" name="search" class="form-control" placeholder="Cari obat..." value="{{ request('search') }}">
            </div>
            <div class="col-md-4">
                <select name="filter" class="form-select">
                    <option value="">-- Semua --</option>
                    <option value="menipis" {{ request('filter') == 'menipis' ? 'selected' : '' }}>Stok Menipis</option>
                    <option value="habis" {{ request('filter') == 'habis' ? 'selected' : '' }}>Stok Habis</option>
                    <option value="expired" {{ request('filter') == 'expired' ? 'selected' : '' }}>Expired</option>
                    <option value="expiring" {{ request('filter') == 'expiring' ? 'selected' : '' }}>Segera Expired (30 hari)</option>
                </select>
            </div>
            <div class="col-md-3">
                <button class="btn btn-primary w-100"><i class="bi bi-search me-1"></i> Filter</button>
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
                        <th>Obat</th>
                        <th>Kategori</th>
                        <th>Stok</th>
                        <th>Expired</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($medicines as $m)
                        <tr>
                            <td>
                                <div class="fw-semibold">{{ $m->nama }}</div>
                                <div class="small text-muted">{{ $m->kode }}</div>
                            </td>
                            <td class="small">{{ $m->category->nama ?? '-' }}</td>
                            <td>
                                <span class="badge bg-{{ $m->stok_badge }}">{{ $m->stok }} {{ $m->satuan }}</span>
                                <div class="small text-muted">min: {{ $m->stok_minimum }}</div>
                            </td>
                            <td class="small">
                                @if($m->expired_date)
                                    <span class="{{ $m->is_expired ? 'text-danger fw-bold' : ($m->is_expiring_soon ? 'text-warning fw-bold' : '') }}">
                                        {{ $m->expired_date->format('d M Y') }}
                                    </span>
                                @else
                                    -
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="text-center text-muted py-3">Tidak ada data</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-4">
    {{ $medicines->links('pagination::bootstrap-5') }}
   
</div>
    </div>
</div>

{{-- MODAL STOCK MOVEMENT --}}
<div class="modal fade" id="modalStock" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('apoteker.stock.movement') }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">Catat Stock Movement</h5>
                    <button class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Obat <span class="text-danger">*</span></label>
                        <select name="medicine_id" class="form-select" required>
                            <option value="">-- Pilih Obat --</option>
                            @foreach($medicines as $m)
                                <option value="{{ $m->id }}">{{ $m->nama }} (stok: {{ $m->stok }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Tipe <span class="text-danger">*</span></label>
                        <select name="tipe" class="form-select" required>
                            <option value="in">Stok Masuk</option>
                            <option value="out">Stok Keluar</option>
                            <option value="adjust">Penyesuaian (set stok)</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Jumlah <span class="text-danger">*</span></label>
                        <input type="number" name="jumlah" class="form-control" min="1" required>
                    </div>
                    <div class="mb-0">
                        <label class="form-label fw-semibold">Keterangan</label>
                        <input type="text" name="keterangan" class="form-control" placeholder="Opsional...">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection