@extends('layouts.admin')

@section('title', 'Dashboard')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="#">Home</a></li>
    <li class="breadcrumb-item active">Dashboard</li>
@endsection

@section('content')

<x-page-header 
    title="Dashboard"
    subtitle="Selamat datang kembali, {{ auth()->user()->name }} ">
    <x-slot:actions>
        <a href="{{ route('admin.registrations.create') }}" class="btn btn-primary btn-sm" style="background-color: #00BFA6; border-color: #00BFA6;">
            <i class="bi bi-plus-lg me-1"></i> Registrasi Baru
        </a>
        <a href="{{ route('admin.antrian') }}" class="btn btn-outline-primary btn-sm">
            <i class="bi bi-list-ol me-1"></i> Antrian
        </a>
    </x-slot:actions>
</x-page-header>

{{-- ============ STAT CARDS ============ --}}
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <x-stat-card 
        label="Total Pasien" 
        :value="number_format($stats['total_pasien'])" 
        icon="people-fill" 
        color="primary" {{-- Tosca Utama --}}
        :subtitle="$stats['total_dokter'] . ' dokter aktif'" />
    </div>
    <div class="col-6 col-md-3">
        <x-stat-card 
        label="Kunjungan Hari Ini" 
        :value="number_format($stats['kunjungan_hari_ini'])" 
        icon="clipboard2-pulse" 
        color="teal" {{-- Tosca Gelap (jika Anda menambahkannya di CSS) --}}
        :subtitle="now()->translatedFormat('l, d F')" />
    </div>
    <div class="col-6 col-md-3">
        <x-stat-card 
        label="Pendapatan Bulan Ini" 
        :value="'Rp ' . number_format($stats['pendapatan_bulan_ini'], 0, ',', '.')" 
        icon="cash-coin" 
        color="info" 
        :subtitle="'Hari ini: Rp ' . number_format($stats['pendapatan_hari_ini'], 0, ',', '.')" />
    </div>
    <div class="col-6 col-md-3">
        <x-stat-card 
        label="Stok Menipis" 
        :value="number_format($stats['stok_menipis'])" 
        icon="exclamation-triangle" 
        color="warning"
        :subtitle="$stats['obat_expired'] . ' obat expired'" />
    </div>
</div>

{{-- ============ ALERT SECTION ============ --}}
@if($stats['pembayaran_pending'] > 0 || $stats['stok_menipis'] > 0 || $stats['obat_expired'] > 0)
    <div class="row g-2 mb-4">
        @if($stats['pembayaran_pending'] > 0)
            <div class="col-md-4">
                <a href="{{ route('admin.dashboard') }}" class="text-decoration-none">
                    <div class="alert alert-warning mb-0 d-flex align-items-center gap-2">
                        <i class="bi bi-cash-stack fs-4"></i>
                        <div>
                            <strong>{{ $stats['pembayaran_pending'] }}</strong> pembayaran pending
                            <div class="small">Menunggu diproses kasir</div>
                        </div>
                    </div>
                </a>
            </div>
        @endif
        @if($stats['stok_menipis'] > 0)
            <div class="col-md-4">
                <div class="alert alert-danger mb-0 d-flex align-items-center gap-2">
                    <i class="bi bi-exclamation-triangle fs-4"></i>
                    <div>
                        <strong>{{ $stats['stok_menipis'] }}</strong> obat stok menipis
                        <div class="small">Segera lakukan restock</div>
                    </div>
                </div>
            </div>
        @endif
        @if($stats['obat_expired'] > 0)
            <div class="col-md-4">
                <div class="alert alert-secondary mb-0 d-flex align-items-center gap-2">
                    <i class="bi bi-calendar-x fs-4"></i>
                    <div>
                        <strong>{{ $stats['obat_expired'] }}</strong> obat sudah expired
                        <div class="small">Perlu dipisahkan dari stok</div>
                    </div>
                </div>
            </div>
        @endif
    </div>
@endif

{{-- ============ CHART ROW 1 ============ --}}
<div class="row g-3 mb-4">
    {{-- KUNJUNGAN 30 HARI --}}
    <div class="col-lg-8">
        <div class="card h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div>
                        <h6 class="fw-bold mb-0">Kunjungan 30 Hari Terakhir</h6>
                        <p class="small text-muted mb-0">Total: {{ array_sum(array_column($kunjunganChart, 'total')) }} kunjungan</p>
                    </div>
                    <span class="badge bg-primary">{{ count($kunjunganChart) }} hari</span>
                </div>
                <canvas id="chartKunjungan" style="max-height: 300px;"></canvas>
            </div>
        </div>
    </div>

    {{-- STATUS KUNJUNGAN HARI INI --}}
    <div class="col-lg-4">
        <div class="card h-100">
            <div class="card-body">
                <h6 class="fw-bold mb-3">Status Kunjungan Hari Ini</h6>
                <canvas id="chartStatus" style="max-height: 180px;"></canvas>

                <div class="mt-3">
                    @php
                        $statusList = [
                            ['key' => 'menunggu',  'label' => 'Menunggu',  'color' => 'warning'],
                            ['key' => 'dipanggil', 'label' => 'Dipanggil', 'color' => 'info'],
                            ['key' => 'diperiksa', 'label' => 'Diperiksa', 'color' => 'primary'],
                            ['key' => 'selesai',   'label' => 'Selesai',   'color' => 'success'],
                            ['key' => 'batal',     'label' => 'Batal',     'color' => 'danger'],
                        ];
                    @endphp
                    @foreach($statusList as $s)
                        <div class="d-flex justify-content-between align-items-center py-1">
                            <div class="d-flex align-items-center gap-2">
                                <span class="badge bg-{{ $s['color'] }}" style="width: 10px; height: 10px; padding: 0; border-radius: 50%;"></span>
                                <span class="small">{{ $s['label'] }}</span>
                            </div>
                            <span class="fw-semibold small">{{ $statusKunjungan[$s['key']] }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>

{{-- ============ CHART ROW 2 ============ --}}
<div class="row g-3 mb-4">
    {{-- PENDAPATAN 12 BULAN --}}
    <div class="col-lg-8">
        <div class="card h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div>
                        <h6 class="fw-bold mb-0">Pendapatan {{ now()->year }}</h6>
                        <p class="small text-muted mb-0">
                            Total: Rp {{ number_format(array_sum(array_column($pendapatanChart, 'total')), 0, ',', '.') }}
                        </p>
                    </div>
                </div>
                <canvas id="chartPendapatan" style="max-height: 280px;"></canvas>
            </div>
        </div>
    </div>

    {{-- TOP 5 PENYAKIT --}}
    <div class="col-lg-4">
        <div class="card h-100">
            <div class="card-body">
                <h6 class="fw-bold mb-3">
                    <i class="bi bi-virus me-1 text-danger"></i> Top 5 Penyakit
                </h6>
                @if($topPenyakit->isEmpty())
                    <x-empty-state icon="virus" title="Belum ada data" message="Data ICD-10 akan muncul di sini" />
                @else
                    @foreach($topPenyakit as $i => $p)
                        <div class="mb-3">
                            <div class="d-flex justify-content-between mb-1">
                                <div class="small">
                                    <span class="badge bg-secondary me-1">{{ $p->icd10_code }}</span>
                                    {{ Str::limit($p->diagnosa ?? '-', 30) }}
                                </div>
                                <span class="fw-bold small">{{ $p->total }}x</span>
                            </div>
                            <div class="progress" style="height: 6px;">
                                <div class="progress-bar bg-danger" 
                                     style="width: {{ ($p->total / $topPenyakit->max('total')) * 100 }}%;"></div>
                            </div>
                        </div>
                    @endforeach
                @endif
            </div>
        </div>
    </div>
</div>

{{-- ============ ROW 3: TOP DOKTER + RECENT ============ --}}
<div class="row g-3 mb-4">
    {{-- TOP 5 DOKTER --}}
    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-body">
                <h6 class="fw-bold mb-3">
                    <i class="bi bi-trophy me-1 text-warning"></i> Top 5 Dokter Bulan Ini
                </h6>
                @forelse($topDokter as $i => $d)
                    <div class="d-flex align-items-center gap-3 py-2 {{ !$loop->last ? 'border-bottom' : '' }}">
                        <div class="fw-bold fs-5 text-muted" style="width: 30px;">
                            {{ $i === 0 ? '🥇' : ($i === 1 ? '🥈' : ($i === 2 ? '🥉' : '#' . ($i + 1))) }}
                        </div>
                        <img src="{{ $d->photo_url }}" class="rounded-circle" width="40" height="40" style="object-fit: cover;">
                        <div class="flex-grow-1">
                            <div class="fw-semibold small">{{ $d->user->name ?? '-' }}</div>
                            <div class="text-muted" style="font-size: .75rem;">{{ $d->spesialisasi }}</div>
                        </div>
                        <div class="text-end">
                            <span class="badge bg-success">{{ $d->registrations_count }} pasien</span>
                        </div>
                    </div>
                @empty
                    <x-empty-state icon="person-badge" title="Belum ada data dokter" />
                @endforelse
            </div>
        </div>
    </div>

    {{-- KUNJUNGAN TERBARU --}}
    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="fw-bold mb-0">
                        <i class="bi bi-clock-history me-1 text-primary"></i> Kunjungan Terbaru
                    </h6>
                    <a href="{{ route('admin.registrations.index') }}" class="btn btn-sm btn-outline-primary">
                        Lihat Semua
                    </a>
                </div>
                @forelse($recentRegistrations as $r)
                    <div class="d-flex align-items-center gap-2 py-2 {{ !$loop->last ? 'border-bottom' : '' }}">
                        <div class="bg-primary rounded-circle d-flex align-items-center justify-content-center text-white fw-bold"
                             style="width: 36px; height: 36px; flex-shrink: 0;">
                            {{ $r->antrian_number }}
                        </div>
                        <div class="flex-grow-1 min-width-0">
                            <!-- PERBAIKAN NULLSAFE DI SINI -->
                            <div class="fw-semibold small text-truncate">
                                {{ $r->patient?->nama_lengkap ?? 'Pasien Tidak Ditemukan' }}
                            </div>
                            <div class="text-muted" style="font-size: .7rem;">
                                {{ $r->doctor?->user?->name ?? '-' }} · {{ $r->tanggal_kunjungan ? $r->tanggal_kunjungan->format('d M Y') : '-' }}
                            </div>
                        </div>
                        <span class="badge bg-{{ $r->status_badge }}">{{ $r->status_label }}</span>
                    </div>
                @empty
                    <x-empty-state icon="inbox" title="Belum ada kunjungan" />
                @endforelse
            </div>
        </div>
    </div>
</div>

{{-- ============ ALERT DETAIL ROW ============ --}}
<div class="row g-3">
    {{-- STOK MENIPIS DETAIL --}}
    <div class="col-lg-6">
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="fw-bold mb-0 text-warning">
                        <i class="bi bi-exclamation-triangle me-1"></i> Stok Obat Menipis
                    </h6>
                </div>
                @forelse($stokMenipisList as $m)
                    <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                        <div>
                            <div class="fw-semibold small">{{ $m->nama }}</div>
                            <div class="text-muted" style="font-size: .7rem;">{{ $m->kode }}</div>
                        </div>
                        <div class="text-end">
                            <span class="badge bg-warning">{{ $m->stok }} {{ $m->satuan }}</span>
                            <div class="text-muted" style="font-size: .7rem;">min: {{ $m->stok_minimum }}</div>
                        </div>
                    </div>
                @empty
                    <p class="text-center text-muted mb-0 py-3">
                        <i class="bi bi-check-circle text-success"></i> Semua stok aman
                    </p>
                @endforelse
            </div>
        </div>
    </div>

    {{-- OBAT EXPIRED --}}
    <div class="col-lg-6">
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="fw-bold mb-0 text-danger">
                        <i class="bi bi-calendar-x me-1"></i> Obat Expired / Segera Expired
                    </h6>
                </div>
                @forelse($obatExpired as $m)
                    <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                        <div>
                            <div class="fw-semibold small">{{ $m->nama }}</div>
                            <div class="text-muted" style="font-size: .7rem;">{{ $m->kode }}</div>
                        </div>
                        <div class="text-end">
                            @if($m->is_expired)
                                <span class="badge bg-danger">Expired</span>
                            @else
                                <span class="badge bg-warning">{{ $m->expired_date->diffForHumans() }}</span>
                            @endif
                            <div class="text-muted" style="font-size: .7rem;">
                                {{ $m->expired_date->format('d M Y') }}
                            </div>
                        </div>
                    </div>
                @empty
                    <p class="text-center text-muted mb-0 py-3">
                        <i class="bi bi-check-circle text-success"></i> Tidak ada obat expired
                    </p>
                @endforelse
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
    // ============ CHART: KUNJUNGAN (Line) ============
    const kunjunganData = @json($kunjunganChart);
    const kunjunganCtx = document.getElementById('chartKunjungan');
    
    new Chart(kunjunganCtx, {
        type: 'line',
        data: {
            labels: kunjunganData.map(k => k.label),
            datasets: [{
                label: 'Kunjungan',
                data: kunjunganData.map(k => k.total),
                borderColor: '#00BFA6', /* Warna diubah ke Tosca */
                backgroundColor: 'rgba(0, 191, 166, 0.1)',
                borderWidth: 2,
                fill: true,
                tension: 0.4,
                pointRadius: 3,
                pointBackgroundColor: '#00BFA6',
                pointBorderColor: '#fff',
                pointBorderWidth: 2,
                pointHoverRadius: 6,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: {
                    backgroundColor: 'rgba(15, 23, 42, 0.9)',
                    padding: 10,
                    cornerRadius: 8,
                    titleFont: { size: 12, weight: 'bold' },
                    bodyFont: { size: 12 },
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: { precision: 0, font: { size: 11 } },
                    grid: { color: 'rgba(0,0,0,0.05)' }
                },
                x: {
                    ticks: { 
                        font: { size: 10 },
                        maxRotation: 45,
                        minRotation: 45,
                    },
                    grid: { display: false }
                }
            }
        }
    });

    // ============ CHART: STATUS (Doughnut) ============
    const statusCtx = document.getElementById('chartStatus');
    
    new Chart(statusCtx, {
        type: 'doughnut',
        data: {
            labels: ['Menunggu', 'Dipanggil', 'Diperiksa', 'Selesai', 'Batal'],
            datasets: [{
                label: 'Kunjungan',
                data: kunjunganData.map(k => k.total),
                borderColor: '#00BFA6', /* Warna Garis Tosca */
                backgroundColor: 'rgba(0, 191, 166, 0.1)', /* Warna Isi Tosca Transparan */
                borderWidth: 3, /* Garis lebih tebal */
                fill: true,
                tension: 0.4, /* Garis lebih melengkung (smooth) */
                pointRadius: 4,
                pointBackgroundColor: '#00BFA6',
                pointBorderColor: '#fff',
                pointBorderWidth: 2,
                pointHoverRadius: 7,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            cutout: '70%',
            plugins: {
                legend: { display: false },
                tooltip: {
                    backgroundColor: 'rgba(15, 23, 42, 0.9)',
                    padding: 10,
                    cornerRadius: 8,
                }
            }
        }
    });

    // ============ CHART: PENDAPATAN (Bar) ============
    const pendapatanData = @json($pendapatanChart);
    const pendapatanCtx = document.getElementById('chartPendapatan');
    
    new Chart(pendapatanCtx, {
        type: 'bar',
        data: {
            labels: pendapatanData.map(p => p.bulan),
            datasets: [{
                label: 'Pendapatan',
                data: pendapatanData.map(p => p.total),
                backgroundColor: 'rgba(0, 191, 166, 0.8)', /* Warna diubah ke Tosca */
                hoverBackgroundColor: 'rgba(0, 191, 166, 1)',
                borderRadius: 8,
                borderSkipped: false,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: {
                    backgroundColor: 'rgba(15, 23, 42, 0.9)',
                    padding: 12,
                    cornerRadius: 8,
                    callbacks: {
                        label: (ctx) => 'Rp ' + ctx.raw.toLocaleString('id-ID')
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        font: { size: 11 },
                        callback: (value) => {
                            if (value >= 1000000) return 'Rp ' + (value / 1000000).toFixed(1) + 'jt';
                            if (value >= 1000) return 'Rp ' + (value / 1000).toFixed(0) + 'rb';
                            return 'Rp ' + value;
                        }
                    },
                    grid: { color: 'rgba(0,0,0,0.05)' }
                },
                x: {
                    ticks: { font: { size: 11 } },
                    grid: { display: false }
                }
            }
        }
    });

    // ============ REFRESH DATA SETIAP 60 DETIK ============
    setTimeout(() => {
        console.log('Auto-refresh dashboard...');
        // Uncomment untuk auto-refresh
        // location.reload();
    }, 60000);
</script>
@endpush