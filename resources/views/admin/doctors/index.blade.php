@extends('layouts.admin')

@section('title', 'Data Dokter')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item active">Dokter</li>
@endsection

@section('content')

<x-page-header 
    title="Data Dokter"
    subtitle="Kelola data dokter klinik">
    <x-slot:actions>
        <a href="{{ route('admin.doctors.create') }}" class="btn btn-primary"style="background-color: #00BFA6; border-color: #00BFA6;">
            <i class="bi bi-plus-lg me-1"></i> Tambah Dokter
        </a>
    </x-slot:actions>
</x-page-header>

<div class="card">
    <div class="card-body">
        @if($doctors->isEmpty())
            <x-empty-state 
                icon="person-badge"
                title="Belum ada dokter"
                message="Tambahkan dokter pertama Anda.">
                <x-slot:action>
                    <a href="{{ route('admin.doctors.create') }}" class="btn btn-primary">
                        <i class="bi bi-plus-lg me-1"></i> Tambah Dokter
                    </a>
                </x-slot:action>
            </x-empty-state>
        @else
            <div class="table-responsive">
                <table class="table table-hover align-middle" id="tabelDokter">
                    <thead>
                        <tr>
                            <th width="60">No</th>
                            <th>Dokter</th>
                            <th>Spesialisasi</th>
                            <th>Poliklinik</th>
                            <th>Biaya</th>
                            <th>Status</th>
                            <th width="140">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($doctors as $i => $d)
                            <tr>
                                <td>{{ $i + 1 }}</td>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <img src="{{ $d->photo_url }}" 
                                             class="rounded-circle" width="40" height="40" 
                                             alt="{{ $d->name }}" style="object-fit: cover;">
                                        <div>
                                            <div class="fw-semibold">{{ $d->name }}</div>
                                            <div class="small text-muted">{{ $d->sip_number }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td>{{ $d->spesialisasi }}</td>
                                <td>{{ $d->poliklinik->nama ?? '-' }}</td>
                                <td>Rp {{ number_format($d->biaya_konsultasi, 0, ',', '.') }}</td>
                                <td>
                                    @if($d->is_active)
                                        <span class="badge bg-success">Aktif</span>
                                    @else
                                        <span class="badge bg-secondary">Nonaktif</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        <a href="{{ route('admin.doctors.show', $d) }}" 
                                           class="btn btn-outline-info" title="Detail">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a href="{{ route('admin.doctors.edit', $d) }}" 
                                           class="btn btn-outline-warning" title="Edit">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <form action="{{ route('admin.doctors.destroy', $d) }}" 
                                              method="POST" class="d-inline form-delete">
                                            @csrf @method('DELETE')
                                            <button type="submit" 
                                                    class="btn btn-outline-danger btn-delete" title="Hapus">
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
    $(document).ready(() => {
        $('#tabelDokter').DataTable({
            language: {
                search: "Cari:",
                lengthMenu: "Tampilkan _MENU_ data",
                info: "Menampilkan _START_ - _END_ dari _TOTAL_ data",
                infoEmpty: "Tidak ada data",
                zeroRecords: "Tidak ada data ditemukan",
                paginate: { first: "Pertama", last: "Terakhir", next: "Berikutnya", previous: "Sebelumnya" }
            }
        });

        $('.btn-delete').on('click', function(e) {
            e.preventDefault();
            const form = $(this).closest('form');
            Swal.fire({
                title: 'Yakin hapus dokter?',
                text: 'Data dokter & akun login akan dihapus permanen.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc3545',
                confirmButtonText: 'Ya, Hapus',
                cancelButtonText: 'Batal',
            }).then(r => { if (r.isConfirmed) form.submit(); });
        });
    });
</script>
@endpush