@extends('layouts.admin')

@section('title', 'Detail Obat')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.medicines.index') }}">Obat</a></li>
    <li class="breadcrumb-item active">{{ $medicine->nama }}</li>
@endsection

@section('content')

<x-page-header title="{{ $medicine->nama }}" subtitle="Kode: {{ $medicine->kode }}">
    <x-slot:actions>
        <a href="{{ route('admin.medicines.edit', $medicine) }}" class="btn btn-warning"><i class="bi bi-pencil me-1"></i> Edit</a>
        <a href="{{ route('admin.medicines.index') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i> Kembali</a>
    </x-slot:actions>
</x-page-header>

<div class="row g-3">
    <div class="col-lg-4">
        <div class="card">
            <div class="card-body text-center">
                @if($medicine->photo)
                    <img src="{{ asset('storage/'.$medicine->photo) }}" class="img-fluid rounded mb-3" style="max-height: 200px;">
                @else
                    <i class="bi bi-capsule display-1 text-muted"></i>
                @endif
                <h5 class="fw-bold">{{ $medicine->nama }}</h5>
                <p class="text-muted small">{{ $medicine->category->nama ?? '-' }}</p>
                <span class="badge bg-{{ $medicine->stok_badge }} fs-6">{{ $medicine->stok }} {{ $medicine->satuan }}</span>
            </div>
        </div>

        @if($medicine->is_expired)
            <div class="alert alert-danger mt-3">
                <i class="bi bi-x-circle-fill"></i> <strong>EXPIRED!</strong><br>
                <small>Sudah expired sejak {{ $medicine->expired_date->format('d M Y') }}</small>
            </div>
        @elseif($medicine->is_expiring_soon)
            <div class="alert alert-warning mt-3">
                <i class="bi bi-exclamation-triangle-fill"></i> <strong>Segera Expired</strong><br>
                <small>Expired {{ $medicine->expired_date->diffForHumans() }}</small>
            </div>
        @endif
    </div>

    <div class="col-lg-8">
        <div class="card">
            <div class="card-body">
                <h6 class="fw-bold mb-3">Detail</h6>
                <table class="table table-sm">
                    <tr><th width="200">Kode</th><td><code>{{ $medicine->kode }}</code></td></tr>
                    <tr><th>Kategori</th><td>{{ $medicine->category->nama ?? '-' }}</td></tr>
                    <tr><th>Satuan</th><td>{{ $medicine->satuan }}</td></tr>
                    <tr><th>Stok</th><td>{{ $medicine->stok }} (min: {{ $medicine->stok_minimum }})</td></tr>
                    <tr><th>Harga Beli</th><td>Rp {{ number_format($medicine->harga_beli, 0, ',', '.') }}</td></tr>
                    <tr><th>Harga Jual</th><td>Rp {{ number_format($medicine->harga_jual, 0, ',', '.') }}</td></tr>
                    <tr><th>Expired</th><td>{{ $medicine->expired_date?->format('d M Y') ?? '-' }}</td></tr>
                    <tr><th>Lokasi Rak</th><td>{{ $medicine->lokasi_rak ?? '-' }}</td></tr>
                    <tr><th>Deskripsi</th><td>{{ $medicine->deskripsi ?? '-' }}</td></tr>
                </table>
            </div>
        </div>

        <div class="card mt-3">
            <div class="card-body">
                <h6 class="fw-bold mb-3">Riwayat Stock Movement (20 terakhir)</h6>
                <div class="table-responsive">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Tanggal</th>
                                <th>Tipe</th>
                                <th>Jumlah</th>
                                <th>Stok</th>
                                <th>Keterangan</th>
                                <th>User</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($medicine->stockMovements as $mv)
                                <tr>
                                    <td class="small">{{ $mv->created_at->format('d/m/y H:i') }}</td>
                                    <td><span class="badge bg-{{ $mv->tipe_badge }}">{{ $mv->tipe_label }}</span></td>
                                    <td class="fw-semibold">{{ $mv->jumlah_display }}</td>
                                    <td class="small">{{ $mv->stok_sebelum }} → {{ $mv->stok_sesudah }}</td>
                                    <td class="small">{{ $mv->keterangan ?? '-' }}</td>
                                    <td class="small">{{ $mv->user->name ?? '-' }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="6" class="text-center text-muted py-3">Belum ada riwayat</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection