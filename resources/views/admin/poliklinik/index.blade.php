@extends('layouts.admin')

@section('title', 'Data Poliklinik')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item active">Poliklinik</li>
@endsection

@section('content')

<x-page-header 
    title="Data Poliklinik"
    subtitle="Kelola semua poliklinik di klinik">
    <x-slot:actions>
        <a href="{{ route('admin.poliklinik.create') }}" class="btn btn-primary" style="background-color: #00BFA6; border-color: #00BFA6;">
            <i class="bi bi-plus-lg me-1"></i> Tambah Poliklinik
        </a>
    </x-slot:actions>
</x-page-header>

<div class="card">
    <div class="card-body">
        @if($poliklinik->isEmpty())
            <x-empty-state 
                icon="hospital"
                title="Belum ada poliklinik"
                message="Mulai dengan menambahkan poliklinik pertama Anda.">
                <x-slot:action>
                    <a href="{{ route('admin.poliklinik.create') }}" class="btn btn-primary">
                        <i class="bi bi-plus-lg me-1"></i> Tambah Poliklinik
                    </a>
                </x-slot:action>
            </x-empty-state>
        @else
            <div class="table-responsive">
                <table class="table table-hover align-middle" id="tabelPoliklinik">
                    <thead>
                        <tr>
                            <th width="60">No</th>
                            <th>Kode</th>
                            <th>Nama</th>
                            <th>Kepala Poli</th>
                            <th>Jumlah Dokter</th>
                            <th>Status</th>
                            <th width="120">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($poliklinik as $i => $p)
                            <tr>
                                <td>{{ $i + 1 }}</td>
                                <td><span class="badge bg-secondary">{{ $p->kode }}</span></td>
                                <td>
                                    <strong>{{ $p->nama }}</strong>
                                    @if($p->deskripsi)
                                        <div class="small text-muted">{{ Str::limit($p->deskripsi, 60) }}</div>
                                    @endif
                                </td>
                                <td>{{ $p->kepalaPoli->user->name ?? '-' }}</td>
                                <td>
                                    <span class="badge bg-info">{{ $p->doctors_count }} dokter</span>
                                </td>
                                <td>
                                    @if($p->is_active)
                                        <span class="badge bg-success">Aktif</span>
                                    @else
                                        <span class="badge bg-secondary">Nonaktif</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        <a href="{{ route('admin.poliklinik.show', $p) }}" 
                                           class="btn btn-outline-info" title="Detail">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a href="{{ route('admin.poliklinik.edit', $p) }}" 
                                           class="btn btn-outline-warning" title="Edit">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <form action="{{ route('admin.poliklinik.destroy', $p) }}" 
                                              method="POST" class="d-inline">
                                            @csrf @method('DELETE')
                                            <button type="submit" 
                                                    class="btn btn-outline-danger btn-delete" 
                                                    title="Hapus">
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
        $('#tabelPoliklinik').DataTable({
            language: {
                search: "Cari:",
                lengthMenu: "Tampilkan _MENU_ data",
                info: "Menampilkan _START_ - _END_ dari _TOTAL_ data",
                infoEmpty: "Tidak ada data",
                zeroRecords: "Tidak ada data ditemukan",
                paginate: {
                    first: "Pertama", last: "Terakhir",
                    next: "Berikutnya", previous: "Sebelumnya"
                }
            }
        });

        // Konfirmasi hapus
        $('.btn-delete').on('click', function(e) {
            e.preventDefault();
            const form = $(this).closest('form');
            Swal.fire({
                title: 'Yakin hapus?',
                text: 'Data poliklinik akan dihapus permanen.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc3545',
                confirmButtonText: 'Ya, Hapus',
                cancelButtonText: 'Batal',
            }).then(r => {
                if (r.isConfirmed) form.submit();
            });
        });
    });
</script>
@endpush