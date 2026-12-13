@extends('layouts.admin')

@section('title', 'Jadwal Dokter')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item active">Jadwal Dokter</li>
@endsection

@section('content')

<x-page-header title="Jadwal Dokter" subtitle="Kelola jadwal praktik dokter">
    <x-slot:actions>
        <a href="{{ route('admin.jadwal.create') }}" class="btn btn-primary" style="background-color: #00BFA6; border-color: #00BFA6;">
            <i class="bi bi-plus-lg me-1"></i> Tambah Jadwal
        </a>
    </x-slot:actions>
</x-page-header>

{{-- FILTER --}}
<div class="card mb-3">
    <div class="card-body">
        <form method="GET" class="row g-2">
            <div class="col-md-5">
                <select name="doctor_id" class="form-select">
                    <option value="">-- Semua Dokter --</option>
                    @foreach($doctors as $d)
                        <option value="{{ $d->id }}" {{ request('doctor_id') == $d->id ? 'selected' : '' }}>
                            {{ $d->user->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4">
                <select name="hari" class="form-select">
                    <option value="">-- Semua Hari --</option>
                    @foreach(['senin','selasa','rabu','kamis','jumat','sabtu','minggu'] as $h)
                        <option value="{{ $h }}" {{ request('hari') == $h ? 'selected' : '' }}>{{ ucfirst($h) }}</option>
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
        @if($jadwal->isEmpty())
            <x-empty-state icon="calendar-week" title="Belum ada jadwal" message="Tambahkan jadwal praktik dokter." />
        @else
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th width="60">No</th>
                            <th>Dokter</th>
                            <th>Poliklinik</th>
                            <th>Hari</th>
                            <th>Jam Praktik</th>
                            <th>Kuota</th>
                            <th>Status</th>
                            <th width="120">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($jadwal as $i => $j)
                            <tr>
                                <td>{{ $i + 1 }}</td>
                                <td>
                                 <div class="fw-semibold">{{ $j->doctor?->user?->name ?? 'Dokter Tidak Ditemukan' }}</div>
                                  <div class="small text-muted">{{ $j->doctor?->spesialisasi ?? '-' }}</div>
                                </td>
                                <td>{{ $j->poliklinik->nama ?? '-' }}</td>
                                <td><span class="badge bg-primary">{{ $j->hari_label }}</span></td>
                                <td>{{ $j->jam }}</td>
                                <td>{{ $j->kuota }} pasien</td>
                                <td>
                                    @if($j->is_active)
                                        <span class="badge bg-success">Aktif</span>
                                    @else
                                        <span class="badge bg-secondary">Nonaktif</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        <a href="{{ route('admin.jadwal.edit', $j) }}" class="btn btn-outline-warning">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <form action="{{ route('admin.jadwal.destroy', $j) }}" method="POST" class="d-inline form-delete">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="btn btn-outline-danger btn-delete">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </div>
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
    $('.btn-delete').on('click', function(e) {
        e.preventDefault();
        const form = $(this).closest('form');
        Swal.fire({
            title: 'Hapus jadwal?', icon: 'warning',
            showCancelButton: true, confirmButtonColor: '#dc3545',
            confirmButtonText: 'Ya, Hapus', cancelButtonText: 'Batal',
        }).then(r => { if (r.isConfirmed) form.submit(); });
    });
</script>
@endpush