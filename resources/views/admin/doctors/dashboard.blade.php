@extends('layouts.admin')

@section('title', 'Dashboard Dokter')

@section('breadcrumb')
    <li class="breadcrumb-item active">Dashboard</li>
@endsection

@section('content')

<x-page-header 
    title="Dashboard Dokter"
    subtitle="Selamat datang, {{ auth()->user()->name }} ">
    <x-slot:actions>
        <a href="{{ route('dokter.antrian') }}" class="btn btn-outline-primary btn-sm">
            <i class="bi bi-list-ol me-1"></i> Semua Antrian
        </a>
    </x-slot:actions>
</x-page-header>

{{-- STAT CARDS --}}
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <x-stat-card label="Antrian Hari Ini" :value="$stats['total_hari_ini']" icon="people-fill" color="primary" />
    </div>
    <div class="col-6 col-md-3">
        <x-stat-card label="Menunggu" :value="$stats['menunggu']" icon="hourglass-split" color="warning" />
    </div>
    <div class="col-6 col-md-3">
        <x-stat-card label="Diperiksa" :value="$stats['diperiksa']" icon="clipboard-pulse" color="info" />
    </div>
    <div class="col-6 col-md-3">
        <x-stat-card label="Selesai" :value="$stats['selesai']" icon="check-circle" color="success" />
    </div>
</div>

<div class="row g-3 mb-4">
    {{-- ANTRIAN AKTIF --}}
    <div class="col-lg-8">
        <div class="card h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="fw-bold mb-0"><i class="bi bi-list-ol me-1"></i> Antrian Aktif</h6>
                    <a href="{{ route('dokter.antrian') }}" class="btn btn-sm btn-outline-primary">
                        Lihat Semua <i class="bi bi-arrow-right"></i>
                    </a>
                </div>

                @forelse($antrian as $r)
                    <div class="d-flex align-items-center gap-3 py-3 {{ !$loop->last ? 'border-bottom' : '' }}">
                        <div class="text-center" style="width: 50px;">
                            <div class="fw-bold fs-4 text-primary">{{ $r->antrian_number }}</div>
                        </div>
                        <div class="flex-grow-1 min-width-0">
                            <div class="fw-semibold">{{ $r->patient->nama_lengkap }}</div>
                            <div class="small text-muted">
                                {{ $r->patient->no_rm }} · {{ $r->patient->umur }} th · {{ $r->patient->jenis_kelamin_text }}
                            </div>
                            <div class="small text-muted text-truncate">
                                <i class="bi bi-chat-left-text"></i> {{ Str::limit($r->keluhan, 60) }}
                            </div>
                        </div>
                        <div class="text-end">
                            <span class="badge bg-{{ $r->status_badge }} mb-2">{{ $r->status_label }}</span>
                            <div>
                                @if($r->status === 'menunggu')
                                    <button class="btn btn-sm btn-primary btn-panggil" data-id="{{ $r->id }}">
                                        <i class="bi bi-megaphone me-1"></i> Panggil
                                    </button>
                                @elseif($r->status === 'dipanggil')
                                    <a href="{{ route('dokter.medical-records.create', $r) }}" class="btn btn-sm btn-info">
                                        <i class="bi bi-clipboard-pulse me-1"></i> Periksa
                                    </a>
                                @elseif($r->status === 'diperiksa')
                                    <a href="{{ route('dokter.medical-records.edit', $r) }}" class="btn btn-sm btn-warning">
                                        <i class="bi bi-pencil me-1"></i> Lanjutkan
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>
                @empty
                    <x-empty-state icon="check-circle" title="Tidak ada antrian aktif" message="Semua pasien sudah ditangani" />
                @endforelse
            </div>
        </div>
    </div>

    {{-- CHART & STATS --}}
    <div class="col-lg-4">
        <div class="card mb-3">
            <div class="card-body">
                <h6 class="fw-bold mb-3">Kunjungan 7 Hari</h6>
                <canvas id="chartKunjunganDokter" style="max-height: 150px;"></canvas>
            </div>
        </div>

        <div class="card">
            <div class="card-body">
                <h6 class="fw-bold mb-3">Statistik Bulan Ini</h6>
                <div class="d-flex justify-content-between py-2 border-bottom">
                    <span class="text-muted small">Total Kunjungan</span>
                    <span class="fw-bold">{{ $statsBulanIni['total_pasien'] }}</span>
                </div>
                <div class="d-flex justify-content-between py-2">
                    <span class="text-muted small">Selesai Ditangani</span>
                    <span class="fw-bold text-success">{{ $statsBulanIni['total_selesai'] }}</span>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- PASIEN TERAKHIR --}}
<div class="card">
    <div class="card-body">
        <h6 class="fw-bold mb-3"><i class="bi bi-clock-history me-1"></i> Pasien Terakhir Ditangani</h6>
        @forelse($recentPatients as $r)
            <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                <div>
                    <div class="fw-semibold small">{{ $r->patient->nama_lengkap }}</div>
                    <div class="text-muted" style="font-size: .75rem;">
                        {{ $r->patient->no_rm }} · {{ $r->tanggal_kunjungan->format('d M Y') }}
                    </div>
                </div>
                <div class="d-flex gap-2">
                    @if($r->medicalRecord)
                        <a href="{{ route('dokter.medical-records.print', $r->medicalRecord) }}" 
                           class="btn btn-sm btn-outline-danger" target="_blank">
                            <i class="bi bi-file-pdf"></i>
                        </a>
                    @endif
                    <a href="{{ route('dokter.patients.history', $r->patient_id) }}" 
                       class="btn btn-sm btn-outline-primary">
                        <i class="bi bi-clock-history"></i> Riwayat
                    </a>
                </div>
            </div>
        @empty
            <p class="text-center text-muted mb-0 py-3">Belum ada pasien</p>
        @endforelse
    </div>
</div>

@endsection

@push('scripts')
<script>
    // Panggil pasien
    $(document).on('click', '.btn-panggil', function() {
        const btn = $(this);
        const id = btn.data('id');
        btn.prop('disabled', true);
        $.post(`/dokter/antrian/${id}/panggil`)
            .done(res => {
                if (res.ok) {
                    if ('speechSynthesis' in window) {
                        const msg = new SpeechSynthesisUtterance(res.message);
                        msg.lang = 'id-ID';
                        speechSynthesis.speak(msg);
                    }
                    Swal.fire({ icon: 'success', title: 'Dipanggil!', text: res.message, timer: 1500, showConfirmButton: false });
                    setTimeout(() => location.reload(), 1500);
                }
            })
            .fail(() => {
                Swal.fire({ icon: 'error', title: 'Gagal', text: 'Coba lagi.' });
                btn.prop('disabled', false);
            });
    });

    // Chart 7 hari
    const chartData = @json($chartKunjungan);
    new Chart(document.getElementById('chartKunjunganDokter'), {
        type: 'line',
        data: {
            labels: chartData.map(c => c.label),
            datasets: [{
                label: 'Kunjungan',
                data: chartData.map(c => c.total),
                borderColor: '#3b82f6',
                backgroundColor: 'rgba(59, 130, 246, 0.15)',
                fill: true,
                tension: 0.4,
                pointRadius: 4,
                pointBackgroundColor: '#3b82f6',
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                y: { beginAtZero: true, ticks: { precision: 0, font: { size: 10 } } },
                x: { ticks: { font: { size: 9 } }, grid: { display: false } }
            }
        }
    });
</script>
@endpush