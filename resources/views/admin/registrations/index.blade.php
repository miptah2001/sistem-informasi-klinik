@extends('layouts.admin')

@section('title', 'Registrasi Pasien')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item active">Registrasi</li>
@endsection

@section('content')

<x-page-header title="Registrasi Pasien" subtitle="Kelola pendaftaran pasien">
    <x-slot:actions>
        <a href="{{ route('admin.registrations.create') }}" class="btn btn-primary" style="background-color: #00BFA6; border-color: #00BFA6;">
    <i class="bi bi-plus-lg me-1"></i> Registrasi Baru
</a>
    </x-slot:actions>
</x-page-header>

{{-- FILTER --}}
<div class="card mb-3">
    <div class="card-body">
        <form method="GET" class="row g-2">
            <div class="col-md-3">
                <input type="date" name="tanggal" class="form-control" value="{{ request('tanggal', today()->toDateString()) }}">
            </div>
            <div class="col-md-3">
                <select name="poliklinik_id" class="form-select">
                    <option value="">-- Semua Poli --</option>
                    @foreach($poliklinik as $p)
                        <option value="{{ $p->id }}" {{ request('poliklinik_id') == $p->id ? 'selected' : '' }}>{{ $p->nama }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <select name="status" class="form-select">
                    <option value="">-- Semua Status --</option>
                    @foreach(['menunggu','dipanggil','diperiksa','selesai','batal'] as $s)
                        <option value="{{ $s }}" {{ request('status') == $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
               <button type="submit" class="btn btn-primary w-100" style="background-color: #00BFA6; border-color: #00BFA6;">
    <i class="bi bi-filter me-1"></i> Filter
</button>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body">
        @if($registrations->isEmpty())
            <x-empty-state icon="clipboard2-plus" title="Belum ada registrasi" />
        @else
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th width="80">Antrian</th>
                            <th>No. Registrasi</th>
                            <th>Pasien</th>
                            <th>Dokter</th>
                            <th>Poli</th>
                            <th>Tanggal</th>
                            <th>Jenis</th>
                            <th>Status</th>
                            <th width="140">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($registrations as $r)
                            <tr>
                                <td>
                                    <span class="badge bg-primary fs-6">{{ $r->antrian_number }}</span>
                                </td>
                                <td><code class="small">{{ $r->no_registrasi }}</code></td>
                                <td>
                                    <div class="fw-semibold">{{ $r->patient->nama_lengkap }}</div>
                                    <div class="small text-muted">{{ $r->patient->no_rm }}</div>
                                </td>
                                <td>{{ $r->doctor->user->name ?? '-' }}</td>
                                <td>{{ $r->poliklinik->nama ?? '-' }}</td>
                                <td>{{ $r->tanggal_kunjungan->format('d M Y') }}</td>
                                <td><span class="badge bg-{{ $r->jenis_pasien === 'bpjs' ? 'success' : ($r->jenis_pasien === 'asuransi' ? 'info' : 'secondary') }}">{{ strtoupper($r->jenis_pasien) }}</span></td>
                                <td>
                                    <span class="badge bg-{{ $r->status_badge }}">{{ $r->status_label }}</span>
                                </td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        <a href="{{ route('admin.registrations.show', $r) }}" class="btn btn-outline-info">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        @if($r->status === 'menunggu')
                                            <button type="button" class="btn btn-outline-success btn-panggil" data-id="{{ $r->id }}">
                                                <i class="bi bi-megaphone"></i>
                                            </button>
                                        @endif
                                        <a href="{{ route('admin.registrations.edit', $r) }}" class="btn btn-outline-warning">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="mt-3">{{ $registrations->links() }}</div>
        @endif
    </div>
</div>

@endsection

@push('scripts')
<script>
    // Panggil pasien via AJAX
    $('.btn-panggil').on('click', function() {
        const btn = $(this);
        const id = btn.data('id');
        btn.prop('disabled', true);
        $.post(`/admin/registrations/${id}/panggil`)
            .done(res => {
                Swal.fire({ icon: 'success', title: 'Dipanggil!', text: res.message, timer: 2000, showConfirmButton: false });
                setTimeout(() => location.reload(), 1000);
            })
            .fail(() => {
                Swal.fire({ icon: 'error', title: 'Gagal', text: 'Coba lagi.' });
                btn.prop('disabled', false);
            });
    });
</script>
@endpush