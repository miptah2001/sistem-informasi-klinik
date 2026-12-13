@extends('layouts.admin')

@section('title', 'Data Obat')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item active">Obat</li>
@endsection

@section('content')

<x-page-header 
    title="Data Obat"
    subtitle="Total {{ $medicines->total() }} obat terdaftar">
    <x-slot:actions>
        <a href="{{ route('admin.medicines.create') }}" class="btn btn-primary" style="background-color: #00BFA6; border-color: #00BFA6;">
            <i class="bi bi-plus-lg me-1"></i> Tambah Obat
        </a>
    </x-slot:actions>
</x-page-header>

{{-- FILTER --}}
<div class="card mb-3">
    <div class="card-body">
        <form method="GET" class="row g-2">
            <div class="col-md-4">
                <input type="text" name="search" class="form-control" placeholder="Cari nama/kode obat..." value="{{ request('search') }}">
            </div>
            <div class="col-md-3">
                <select name="category_id" class="form-select">
                    <option value="">-- Semua Kategori --</option>
                    @foreach($categories as $c)
                        <option value="{{ $c->id }}" {{ request('category_id') == $c->id ? 'selected' : '' }}>{{ $c->nama }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <select name="status" class="form-select">
                    <option value="">-- Semua Status --</option>
                    <option value="menipis" {{ request('status') == 'menipis' ? 'selected' : '' }}>Stok Menipis</option>
                    <option value="habis" {{ request('status') == 'habis' ? 'selected' : '' }}>Stok Habis</option>
                    <option value="expired" {{ request('status') == 'expired' ? 'selected' : '' }}>Expired</option>
                </select>
            </div>
            <div class="col-md-2">
                <button class="btn btn-primary w-100" style="background-color: #00BFA6; border-color: #00BFA6;"><i class="bi bi-search me-1"></i> Filter</button>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body">
        @if($medicines->isEmpty())
            <x-empty-state icon="capsule" title="Belum ada obat" message="Tambahkan obat pertama Anda." />
        @else
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th width="60">No</th>
                            <th>Obat</th>
                            <th>Kategori</th>
                            <th>Stok</th>
                            <th>Harga Jual</th>
                            <th>Expired</th>
                            <th>Status</th>
                            <th width="120">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($medicines as $i => $m)
                            <tr>
                                <td>{{ $medicines->firstItem() + $i }}</td>
                                <td>
                                    <div class="fw-semibold">{{ $m->nama }}</div>
                                    <div class="small text-muted">{{ $m->kode }} · {{ $m->satuan }}</div>
                                </td>
                                <td class="small">{{ $m->category->nama ?? '-' }}</td>
                                <td>
                                    <span class="badge bg-{{ $m->stok_badge }}">
                                        {{ $m->stok }} {{ $m->satuan }}
                                    </span>
                                    @if($m->stok <= $m->stok_minimum && $m->stok > 0)
                                        <div class="small text-warning"><i class="bi bi-exclamation-triangle"></i> Menipis</div>
                                    @endif
                                </td>
                                <td>Rp {{ number_format($m->harga_jual, 0, ',', '.') }}</td>
                                <td class="small">
                                    @if($m->expired_date)
                                        <span class="{{ $m->is_expired ? 'text-danger fw-bold' : ($m->is_expiring_soon ? 'text-warning fw-bold' : '') }}">
                                            {{ $m->expired_date->format('d M Y') }}
                                        </span>
                                    @else
                                        -
                                    @endif
                                </td>
                                <td>
                                    @if($m->is_active)
                                        <span class="badge bg-success">Aktif</span>
                                    @else
                                        <span class="badge bg-secondary">Nonaktif</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        <a href="{{ route('admin.medicines.show', $m) }}" class="btn btn-outline-info"><i class="bi bi-eye"></i></a>
                                        <a href="{{ route('admin.medicines.edit', $m) }}" class="btn btn-outline-warning"><i class="bi bi-pencil"></i></a>
                                        <form action="{{ route('admin.medicines.destroy', $m) }}" method="POST" class="d-inline form-delete">
                                            @csrf @method('DELETE')
                                            <button class="btn btn-outline-danger btn-delete"><i class="bi bi-trash"></i></button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="mt-3">{{ $medicines->links('pagination::bootstrap-5') }}</div>
        @endif
    </div>
</div>

@endsection

@push('scripts')
<script>
    $('.btn-delete').on('click', function(e) {
        e.preventDefault();
        const form = $(this).closest('form');
        Swal.fire({
            title: 'Hapus obat?', icon: 'warning',
            showCancelButton: true, confirmButtonColor: '#dc3545',
            confirmButtonText: 'Ya, Hapus', cancelButtonText: 'Batal',
        }).then(r => { if (r.isConfirmed) form.submit(); });
    });
</script>
@endpush