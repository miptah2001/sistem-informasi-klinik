@extends('layouts.admin')

@section('title', 'Antrian Hari Ini')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item active">Antrian</li>
@endsection

@section('content')

<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h4 class="fw-bold mb-1"><i class="bi bi-list-ol me-2"></i>Antrian Real-time</h4>
        <p class="text-muted small mb-0">Auto-refresh setiap 5 detik</p>
    </div>
    <div class="d-flex gap-2">
        <form method="GET" class="d-flex gap-2">
            <input type="date" name="tanggal" class="form-control form-control-sm" 
                   value="{{ $tanggal }}">
            <select name="poliklinik_id" class="form-select form-select-sm">
                <option value="">-- Semua Poli --</option>
                @foreach($poliklinik as $p)
                    <option value="{{ $p->id }}" {{ request('poliklinik_id') == $p->id ? 'selected' : '' }}>{{ $p->nama }}</option>
                @endforeach
            </select>
            <button class="btn btn-sm btn-primary" style="background-color: #00BFA6; border-color: #00BFA6;">Filter</button>
        </form>
    </div>
</div>

{{-- NOW SERVING --}}
@if($nowServing)
    <div class="card text-white mb-4" style="background: linear-gradient(135deg, #10b981, #059669); border: none;">
        <div class="card-body py-4 d-flex align-items-center justify-content-between">
            <div>
                <div class="small opacity-75 mb-1"><i class="bi bi-broadcast"></i> SEDANG DIPANGGIL</div>
                <div class="display-6 fw-bold">{{ $nowServing->antrian_number }}</div>
                <div class="fs-5">{{ $nowServing->patient->nama_lengkap }}</div>
                <div class="small opacity-75 mt-1">{{ $nowServing->doctor->user->name ?? '-' }} - {{ $nowServing->poliklinik->nama }}</div>
            </div>
            <i class="bi bi-megaphone" style="font-size: 6rem; opacity: .3;"></i>
        </div>
    </div>
@endif

{{-- STATISTIK --}}
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="stat-card" style="background: linear-gradient(135deg, #64748b, #475569);">
            <div>
                <div class="stat-card-label">Total</div>
                <div class="stat-card-value" id="stat-total">{{ $stats['total'] }}</div>
            </div>
            <div class="stat-card-icon"><i class="bi bi-people"></i></div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card" style="background: linear-gradient(135deg, #f59e0b, #d97706);">
            <div>
                <div class="stat-card-label">Menunggu</div>
                <div class="stat-card-value" id="stat-menunggu">{{ $stats['menunggu'] }}</div>
            </div>
            <div class="stat-card-icon"><i class="bi bi-hourglass-split"></i></div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card" style="background: linear-gradient(135deg, #3b82f6, #2563eb);">
            <div>
                <div class="stat-card-label">Diperiksa</div>
                <div class="stat-card-value" id="stat-diperiksa">{{ $stats['diperiksa'] }}</div>
            </div>
            <div class="stat-card-icon"><i class="bi bi-clipboard-pulse"></i></div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card" style="background: linear-gradient(135deg, #10b981, #059669);">
            <div>
                <div class="stat-card-label">Selesai</div>
                <div class="stat-card-value" id="stat-selesai">{{ $stats['selesai'] }}</div>
            </div>
            <div class="stat-card-icon"><i class="bi bi-check-circle"></i></div>
        </div>
    </div>
</div>

{{-- LIST ANTRIAN --}}
<div class="card">
    <div class="card-body">
        <h6 class="fw-bold mb-3"><i class="bi bi-list-check me-1"></i> Daftar Antrian</h6>

        <div id="antrianList">
            @forelse($registrations as $r)
                <div class="d-flex align-items-center gap-3 py-3 border-bottom" data-id="{{ $r->id }}">
                    <div class="text-center" style="width: 60px;">
                        <div class="fw-bold fs-4 text-primary">{{ $r->antrian_number }}</div>
                    </div>
                    <div class="flex-grow-1">
                        <div class="fw-semibold">{{ $r->patient->nama_lengkap }}</div>
                        <div class="small text-muted">
                            <i class="bi bi-person-badge"></i> {{ $r->doctor->user->name ?? '-' }} 
                            · {{ $r->poliklinik->nama }}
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
                        @endif
                    </div>
                </div>
            @empty
                <x-empty-state icon="inbox" title="Belum ada antrian" message="Antrian akan muncul di sini." />
            @endforelse
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
    // ============ PANGGIL PASIEN ============
    $(document).on('click', '.btn-panggil', function() {
        const btn = $(this);
        const id = btn.data('id');
        btn.prop('disabled', true);

        $.post(`/admin/antrian/${id}/panggil`)
            .done(res => {
                if (res.ok) {
                    // Suara notifikasi (pakai Web Speech API)
                    if ('speechSynthesis' in window) {
                        const msg = new SpeechSynthesisUtterance(res.message);
                        msg.lang = 'id-ID';
                        msg.rate = 0.9;
                        speechSynthesis.speak(msg);
                    }

                    Swal.fire({
                        icon: 'success', 
                        title: 'Dipanggil!', 
                        text: res.message,
                        timer: 2000, 
                        showConfirmButton: false,
                    });
                    setTimeout(() => location.reload(), 1500);
                }
            })
            .fail(() => {
                Swal.fire({ icon: 'error', title: 'Gagal', text: 'Coba lagi.' });
                btn.prop('disabled', false);
            });
    });

    // ============ AUTO REFRESH (Polling 5 detik) ============
    setInterval(() => {
        $.get('{{ route('admin.antrian.api') }}', { 
            tanggal: '{{ $tanggal }}',
            poliklinik_id: '{{ request('poliklinik_id') }}'
        }).done(res => {
            // Update stats
            $('#stat-total').text(res.stats.total);
            $('#stat-menunggu').text(res.stats.menunggu);
            $('#stat-diperiksa').text(res.stats.diperiksa);
            $('#stat-selesai').text(res.stats.selesai);
        });
    }, 5000);
</script>
@endpush