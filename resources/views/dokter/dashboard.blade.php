@extends('layouts.admin')

@section('title', 'Dashboard Dokter')

@section('breadcrumb')
    <li class="breadcrumb-item active">Dashboard</li>
@endsection

@section('content')

<x-page-header 
    title="Dashboard Dokter"
    subtitle="Selamat datang, {{ auth()->user()->name }} " />

{{-- STAT CARDS --}}
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
       <x-stat-card label="Total Antrian" :value="$stats['total_hari_ini']" icon="people-fill" color="primary" />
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

{{-- ANTRIAN HARI INI --}}
<div class="card">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h6 class="fw-bold mb-0"><i class="bi bi-list-ol me-1"></i> Antrian Hari Ini</h6>
            <a href="{{ route('dokter.antrian') }}" class="btn btn-sm btn-outline-primary">
                Lihat Semua <i class="bi bi-arrow-right"></i>
            </a>
        </div>

        @forelse($antrian as $r)
            <div class="d-flex align-items-center gap-3 py-3 border-bottom">
                <div class="text-center" style="width: 60px;">
                    <div class="fw-bold fs-4 text-primary">{{ $r->antrian_number }}</div>
                </div>
                <div class="flex-grow-1">
                    <div class="fw-semibold">{{ $r->patient->nama_lengkap }}</div>
                    <div class="small text-muted">
                        {{ $r->patient->no_rm }} · {{ $r->patient->umur }} th · {{ $r->patient->jenis_kelamin_text }}
                    </div>
                    <div class="small text-muted">
                        <i class="bi bi-chat-left-text"></i> {{ Str::limit($r->keluhan, 60) }}
                    </div>
                </div>
                <div>
                    <span class="badge bg-{{ $r->status_badge }}">{{ $r->status_label }}</span>
                </div>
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
        @empty
            <x-empty-state icon="inbox" title="Belum ada antrian" message="Antrian hari ini akan muncul di sini." />
        @endforelse
    </div>
</div>

@endsection

@push('scripts')
<script>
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
</script>
@endpush