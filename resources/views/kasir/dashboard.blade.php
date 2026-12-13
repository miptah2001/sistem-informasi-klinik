@extends('layouts.admin')

@section('title', 'Dashboard Kasir')

@section('breadcrumb')
    <li class="breadcrumb-item active">Dashboard Kasir</li>
@endsection

@section('content')

<x-page-header 
    title="Dashboard Kasir"
    subtitle="Selamat datang, {{ auth()->user()->name }} " />

{{-- STAT CARDS --}}
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <x-stat-card label="Pembayaran Pending" :value="$stats['pending']" icon="clock-history" color="warning" />
    </div>
    <div class="col-6 col-md-3">
        <x-stat-card label="Transaksi Hari Ini" :value="$stats['transaksi_hari_ini']" icon="receipt" color="primary" />
    </div>
    <div class="col-6 col-md-3">
        <x-stat-card label="Pendapatan Hari Ini" :value="'Rp ' . number_format($stats['pendapatan_hari_ini'], 0, ',', '.')" icon="cash-coin" color="success" />
    </div>
    <div class="col-6 col-md-3">
        <x-stat-card label="Pendapatan Bulan Ini" :value="'Rp ' . number_format($stats['pendapatan_bulan_ini'], 0, ',', '.')" icon="graph-up-arrow" color="info" />
    </div>
</div>
<div class="row g-3 mb-4">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <h6 class="fw-bold mb-3"><i class="bi bi-graph-up me-1"></i> Pendapatan 7 Hari Terakhir</h6>
                <canvas id="chartPendapatanKasir" style="max-height: 200px;"></canvas>
            </div>
        </div>
    </div>
</div>
<div class="row g-3">
    {{-- PENDING PAYMENTS --}}
    <div class="col-lg-8">
        <div class="card h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between mb-3">
                    <h6 class="fw-bold mb-0"><i class="bi bi-clock-history me-1"></i> Pembayaran Pending</h6>
                    <a href="{{ route('kasir.payments') }}" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
                </div>

                @forelse($pendingPayments as $p)
                    <div class="d-flex justify-content-between align-items-center border-bottom py-2">
                        <div>
                            <div class="fw-semibold small">{{ $p->patient->nama_lengkap }}</div>
                            <div class="text-muted" style="font-size: .75rem;">
                                {{ $p->no_invoice }} · {{ $p->registration->poliklinik->nama ?? '-' }} · {{ $p->created_at->diffForHumans() }}
                            </div>
                        </div>
                        <div class="text-end">
                            <div class="fw-bold small">Rp {{ number_format($p->total, 0, ',', '.') }}</div>
                            <a href="{{ route('kasir.payments.process', $p) }}" class="btn btn-sm btn-primary">
                                <i class="bi bi-arrow-right"></i> Proses
                            </a>
                        </div>
                    </div>
                @empty
                    <div class="text-center text-muted py-4">
                        <i class="bi bi-check2-circle display-4 text-success"></i>
                        <p class="mt-2 mb-0">Tidak ada pembayaran pending</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    {{-- RECENT PAID --}}
    <div class="col-lg-4">
        <div class="card h-100">
            <div class="card-body">
                <h6 class="fw-bold mb-3"><i class="bi bi-check-circle me-1 text-success"></i> Transaksi Terakhir</h6>

                @forelse($recentPaid as $p)
                    <div class="border-bottom py-2">
                        <div class="d-flex justify-content-between">
                            <div class="fw-semibold small">{{ $p->patient->nama_lengkap }}</div>
                            <div class="small fw-bold text-success">Rp {{ number_format($p->total, 0, ',', '.') }}</div>
                        </div>
                        <div class="text-muted" style="font-size: .7rem;">
                            {{ $p->no_invoice }} · {{ $p->tanggal_bayar->diffForHumans() }}
                        </div>
                    </div>
                @empty
                    <p class="text-muted text-center py-3 mb-0">Belum ada transaksi</p>
                @endforelse
            </div>
        </div>
    </div>
</div>

@endsection
@push('scripts')
<script>
    const chartPendapatan = @json($chartPendapatan ?? []);
    new Chart(document.getElementById('chartPendapatanKasir'), {
        type: 'line',
        data: {
            labels: chartPendapatan.map(c => c.label),
            datasets: [{
                label: 'Pendapatan',
                data: chartPendapatan.map(c => c.total),
                borderColor: '#10b981',
                backgroundColor: 'rgba(16, 185, 129, 0.15)',
                fill: true,
                tension: 0.4,
                pointRadius: 5,
                pointBackgroundColor: '#10b981',
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: {
                    callbacks: {
                        label: (ctx) => 'Rp ' + ctx.raw.toLocaleString('id-ID')
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: (v) => v >= 1000000 ? 'Rp ' + (v/1000000).toFixed(1) + 'jt' : 'Rp ' + (v/1000).toFixed(0) + 'rb'
                    }
                },
                x: { grid: { display: false } }
            }
        }
    });
</script>
@endpush