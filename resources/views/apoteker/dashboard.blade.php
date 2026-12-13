@extends('layouts.admin')

@section('title', 'Dashboard Apoteker')

@section('breadcrumb')
    <li class="breadcrumb-item active">Dashboard Apoteker</li>
@endsection

@section('content')

<x-page-header title="Dashboard Apoteker" subtitle="Selamat datang, {{ auth()->user()->name }} " />

{{-- STAT CARDS --}}


<div class="row g-3 mb-4">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <h6 class="fw-bold mb-3"><i class="bi bi-graph-up me-1"></i> Resep Masuk 7 Hari Terakhir</h6>
                <canvas id="chartResep" style="max-height: 180px;"></canvas>
            </div>
        </div>
    </div>
</div>
<div class="row g-3 mb-4">
    <div class="col-6 col-md-4 col-xl-2">
        <x-stat-card label="Resep Pending" :value="$stats['resep_pending']" icon="prescription2" color="warning" />
    </div>
    <div class="col-6 col-md-4 col-xl-2">
        <x-stat-card label="Siap Diserahkan" :value="$stats['resep_disiapkan']" icon="box-seam" color="info" />
    </div>
    <div class="col-6 col-md-4 col-xl-2">
        <x-stat-card label="Stok Menipis" :value="$stats['stok_menipis']" icon="exclamation-triangle" color="danger" />
    </div>
    <div class="col-6 col-md-4 col-xl-2">
        <x-stat-card label="Obat Habis" :value="$stats['obat_habis']" icon="x-circle" color="secondary" />
    </div>
    <div class="col-6 col-md-4 col-xl-2">
        <x-stat-card label="Obat Expired" :value="$stats['obat_expired']" icon="calendar-x" color="danger" />
    </div>
    <div class="col-6 col-md-4 col-xl-2">
        <x-stat-card label="Segera Expired" :value="$stats['obat_expiring_soon']" icon="calendar-event" color="warning" />
    </div>
</div>

<div class="row g-3">
    {{-- RESEP PENDING --}}
    <div class="col-lg-7">
        <div class="card h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between mb-3">
                    <h6 class="fw-bold mb-0"><i class="bi bi-prescription2 me-1"></i> Resep Terbaru (Pending)</h6>
                    <a href="{{ route('apoteker.prescriptions') }}" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
                </div>

                @forelse($resepPending as $p)
                    <div class="d-flex justify-content-between align-items-center border-bottom py-2">
                        <div>
                            <div class="fw-semibold small">{{ $p->medicalRecord->patient->nama_lengkap }}</div>
                            <div class="text-muted" style="font-size: .75rem;">
                                {{ $p->kode_resep }} · {{ $p->items->count() }} item · {{ $p->created_at->diffForHumans() }}
                            </div>
                        </div>
                        <a href="{{ route('apoteker.prescriptions.show', $p) }}" class="btn btn-sm btn-primary">
                            <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                @empty
                    <div class="text-center text-muted py-4">
                        <i class="bi bi-check2-circle display-4"></i>
                        <p class="mt-2 mb-0">Tidak ada resep pending</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    {{-- STOK MENIPIS --}}
    <div class="col-lg-5">
        <div class="card h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between mb-3">
                    <h6 class="fw-bold mb-0 text-warning"><i class="bi bi-exclamation-triangle me-1"></i> Stok Menipis</h6>
                </div>
                @forelse($stokMenipis as $m)
                    <div class="d-flex justify-content-between border-bottom py-2 small">
                        <div>
                            <div class="fw-semibold">{{ $m->nama }}</div>
                            <div class="text-muted" style="font-size: .7rem;">{{ $m->kode }}</div>
                        </div>
                        <div class="text-end">
                            <span class="badge bg-warning">{{ $m->stok }}</span>
                            <div class="text-muted" style="font-size: .7rem;">min: {{ $m->stok_minimum }}</div>
                        </div>
                    </div>
                @empty
                    <div class="text-center text-muted py-4">
                        <i class="bi bi-check-circle display-4 text-success"></i>
                        <p class="mt-2 mb-0">Semua stok aman</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    {{-- OBAT EXPIRED --}}
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <h6 class="fw-bold mb-3 text-danger"><i class="bi bi-calendar-x me-1"></i> Obat Expired / Segera Expired</h6>
                @if($obatExpired->isEmpty())
                    <p class="text-muted text-center py-3 mb-0">Tidak ada obat expired</p>
                @else
                    <div class="table-responsive">
                        <table class="table table-sm mb-0">
                            <thead>
                                <tr>
                                    <th>Obat</th>
                                    <th>Stok</th>
                                    <th>Expired</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($obatExpired as $m)
                                    <tr>
                                        <td>{{ $m->nama }}</td>
                                        <td>{{ $m->stok }}</td>
                                        <td>{{ $m->expired_date->format('d M Y') }}</td>
                                        <td>
                                            @if($m->is_expired)
                                                <span class="badge bg-danger">Expired</span>
                                            @else
                                                <span class="badge bg-warning">{{ $m->expired_date->diffForHumans() }}</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

@endsection
@push('scripts')
<script>
    const chartResep = @json($chartResep ?? []);
    new Chart(document.getElementById('chartResep'), {
        type: 'bar',
        data: {
            labels: chartResep.map(c => c.label),
            datasets: [{
                label: 'Resep',
                data: chartResep.map(c => c.total),
                backgroundColor: 'rgba(59, 130, 246, 0.8)',
                borderRadius: 6,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                y: { beginAtZero: true, ticks: { precision: 0 } },
                x: { grid: { display: false } }
            }
        }
    });
</script>
@endpush