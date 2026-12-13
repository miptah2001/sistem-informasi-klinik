@extends('layouts.admin')

@section('title', 'Antrian Pasien')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dokter.dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item active">Antrian</li>
@endsection

@section('content')

<x-page-header title="Antrian Pasien Hari Ini" subtitle="Kelola pasien yang akan diperiksa" />

<div class="card">
    <div class="card-body">
        @if($registrations->isEmpty())
            <x-empty-state icon="inbox" title="Belum ada pasien" message="Antrian akan muncul di sini." />
        @else
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th width="80">Antrian</th>
                            <th>Pasien</th>
                            <th>Keluhan</th>
                            <th>Jenis</th>
                            <th>Status</th>
                            <th width="180">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($registrations as $r)
                            <tr>
                                <td><span class="badge bg-primary fs-6">{{ $r->antrian_number }}</span></td>
                                <td>
                                    <div class="fw-semibold">{{ $r->patient->nama_lengkap }}</div>
                                    <div class="small text-muted">{{ $r->patient->no_rm }} · {{ $r->patient->umur }} th</div>
                                </td>
                                <td class="small">{{ Str::limit($r->keluhan, 60) }}</td>
                                <td><span class="badge bg-secondary">{{ strtoupper($r->jenis_pasien) }}</span></td>
                                <td><span class="badge bg-{{ $r->status_badge }}">{{ $r->status_label }}</span></td>
                                <td>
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
                                    @elseif($r->status === 'selesai' && $r->medicalRecord)
                                        <a href="{{ route('dokter.medical-records.print', $r->medicalRecord) }}" class="btn btn-sm btn-outline-secondary" target="_blank">
                                            <i class="bi bi-printer"></i> Cetak
                                        </a>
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
            });
    });
</script>
@endpush