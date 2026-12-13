@extends('layouts.admin')

@section('title', 'Pembayaran')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('kasir.dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item active">Pembayaran</li>
@endsection

@section('content')

<x-page-header title="Pembayaran" subtitle="Kelola pembayaran pasien" />

{{-- FILTER --}}
<div class="card mb-3">
    <div class="card-body">
        <form method="GET" class="row g-2">
            <div class="col-md-4">
                <input type="text" name="search" class="form-control" placeholder="Cari No. Invoice / nama pasien" value="{{ request('search') }}">
            </div>
            <div class="col-md-3">
                <select name="status" class="form-select">
                    <option value="">-- Pending --</option>
                    <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="paid" {{ request('status') == 'paid' ? 'selected' : '' }}>Lunas</option>
                    <option value="all" {{ request('status') == 'all' ? 'selected' : '' }}>Semua</option>
                </select>
            </div>
            <div class="col-md-3">
                <input type="date" name="tanggal" class="form-control" value="{{ request('tanggal') }}">
            </div>
            <div class="col-md-2">
                <button class="btn btn-primary w-100"><i class="bi bi-search me-1"></i> Filter</button>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body">
        @if($payments->isEmpty())
            <x-empty-state icon="cash-coin" title="Tidak ada pembayaran" />
        @else
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>No. Invoice</th>
                            <th>Pasien</th>
                            <th>Poli</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>Tanggal</th>
                            <th width="180">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($payments as $p)
                            <tr>
                                <td><code class="small">{{ $p->no_invoice }}</code></td>
                                <td>
                                    <div class="fw-semibold">{{ $p->patient->nama_lengkap }}</div>
                                    <div class="small text-muted">{{ $p->patient->no_rm }}</div>
                                </td>
                                <td class="small">{{ $p->registration->poliklinik->nama ?? '-' }}</td>
                                <td class="fw-bold">Rp {{ number_format($p->total, 0, ',', '.') }}</td>
                                <td><span class="badge bg-{{ $p->status_badge }}">{{ $p->status_label }}</span></td>
                                <td class="small">
                                    {{ $p->tanggal_bayar ? $p->tanggal_bayar->format('d M Y H:i') : $p->created_at->format('d M Y H:i') }}
                                </td>
                                <td>
                                    @if($p->status === 'pending')
                                        <a href="{{ route('kasir.payments.process', $p) }}" class="btn btn-sm btn-primary">
                                            <i class="bi bi-cash-coin me-1"></i> Bayar
                                        </a>
                                    @else
                                        <div class="btn-group btn-group-sm">
                                            <a href="{{ route('kasir.payments.invoice', $p) }}" class="btn btn-outline-info" title="Invoice">
                                                <i class="bi bi-file-text"></i>
                                            </a>
                                            <a href="{{ route('kasir.payments.invoice-pdf', $p) }}" class="btn btn-outline-danger" target="_blank" title="PDF">
                                                <i class="bi bi-file-pdf"></i>
                                            </a>
                                            <a href="{{ route('kasir.payments.receipt', $p) }}" class="btn btn-outline-secondary" target="_blank" title="Struk">
                                                <i class="bi bi-receipt"></i>
                                            </a>
                                        </div>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="mt-3">{{ $payments->links() }}</div>
        @endif
    </div>
</div>

@endsection