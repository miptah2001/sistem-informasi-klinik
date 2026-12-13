@extends('layouts.admin')

@section('title', 'Resep Masuk')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('apoteker.dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item active">Resep</li>
@endsection

@section('content')

<x-page-header title="Resep Masuk" subtitle="Proses resep dari dokter" />

<div class="card mb-3">
    <div class="card-body">
        <form method="GET" class="row g-2">
            <div class="col-md-4">
                <input type="text" name="search" class="form-control" placeholder="Cari kode resep/nama pasien/No. RM" value="{{ request('search') }}">
            </div>
            <div class="col-md-3">
                <select name="status" class="form-select">
                    <option value="">-- Pending + Disiapkan --</option>
                    <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="disiapkan" {{ request('status') == 'disiapkan' ? 'selected' : '' }}>Disiapkan</option>
                    <option value="selesai" {{ request('status') == 'selesai' ? 'selected' : '' }}>Selesai</option>
                    <option value="diambil" {{ request('status') == 'diambil' ? 'selected' : '' }}>Diambil</option>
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
        @if($prescriptions->isEmpty())
            <x-empty-state icon="prescription2" title="Tidak ada resep" />
        @else
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>Kode Resep</th>
                            <th>Pasien</th>
                            <th>Dokter</th>
                            <th>Item</th>
                            <th>Tanggal</th>
                            <th>Status</th>
                            <th width="100">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($prescriptions as $p)
                            <tr>
                                <td><code>{{ $p->kode_resep }}</code></td>
                                <td>
                                    <div class="fw-semibold">{{ $p->medicalRecord->patient->nama_lengkap }}</div>
                                    <div class="small text-muted">{{ $p->medicalRecord->patient->no_rm }}</div>
                                </td>
                                <td class="small">{{ $p->medicalRecord->doctor->user->name }}</td>
                                <td><span class="badge bg-info">{{ $p->items->count() }} obat</span></td>
                                <td class="small">{{ $p->created_at->format('d M Y H:i') }}</td>
                                <td><span class="badge bg-{{ $p->status_badge }}">{{ ucfirst($p->status) }}</span></td>
                                <td>
                                    <a href="{{ route('apoteker.prescriptions.show', $p) }}" class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-eye"></i> Detail
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="mt-3">{{ $prescriptions->links() }}</div>
        @endif
    </div>
</div>

@endsection