@extends('layouts.admin')

@section('title', 'Data Pasien')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item active">Pasien</li>
@endsection

@section('content')

<x-page-header 
    title="Data Pasien"
    subtitle="Total {{ $patients->total() }} pasien terdaftar">
    <x-slot:actions>
        <!-- Tombol Tosca -->
        <a href="{{ route('admin.patients.create') }}" class="btn btn-primary" style="background-color: #00BFA6; border-color: #00BFA6;">
            <i class="bi bi-plus-lg me-1"></i> Tambah Pasien
        </a>
    </x-slot:actions>
</x-page-header>

{{-- SEARCH BOX --}}
<div class="card mb-3">
    <div class="card-body">
        <form method="GET" action="{{ route('admin.patients.index') }}" class="row g-2">
            <div class="col-md-10">
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-search"></i></span>
                    <input type="text" name="search" class="form-control" 
                           placeholder="Cari berdasarkan nama, No. RM, NIK, atau no. telepon..."
                           value="{{ request('search') }}">
                </div>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary w-100" style="background-color: #00BFA6; border-color: #00BFA6;">
                    <i class="bi bi-search me-1"></i> Cari
                </button>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body">
        @if($patients->isEmpty())
            <x-empty-state 
                icon="people"
                title="Belum ada pasien"
                message="{{ request('search') ? 'Tidak ada pasien dengan kata kunci tersebut.' : 'Mulai dengan menambahkan pasien pertama.' }}">
                <x-slot:action>
                    @if(!request('search'))
                        <a href="{{ route('admin.patients.create') }}" class="btn btn-primary" style="background-color: #00BFA6; border-color: #00BFA6;">
                            <i class="bi bi-plus-lg me-1"></i> Tambah Pasien
                        </a>
                    @endif
                </x-slot:action>
            </x-empty-state>
        @else
            <!-- Gunakan table-responsive agar tabel bisa di-scroll di HP dan tidak tembus layar -->
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th width="60">No</th>
                            <th>Pasien</th>
                            <th>No. RM</th>
                            <th>NIK</th>
                            <th>Umur / JK</th>
                            <th>Gol. Darah</th>
                            <th>No. Telp</th>
                            <th width="140">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($patients as $i => $p)
                            <tr>
                                <td>{{ $patients->firstItem() + $i }}</td>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <img src="{{ $p->photo_url }}" 
                                             class="rounded-circle" width="40" height="40"
                                             style="object-fit: cover;" alt="{{ $p->nama_lengkap }}">
                                        <div>
                                            <div class="fw-semibold">{{ $p->nama_lengkap }}</div>
                                            <div class="small text-muted">{{ $p->tempat_lahir }}, {{ $p->tanggal_lahir?->format('d M Y') }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <a href="{{ route('admin.patients.show', $p) }}" 
                                       class="badge text-decoration-none" style="background-color: #00BFA6;">
                                        {{ $p->no_rm }}
                                    </a>
                                </td>
                                <td><code class="small">{{ $p->nik }}</code></td>
                                <td>
                                    <div class="small">
                                        <div class="fw-semibold">{{ $p->umur }} tahun</div>
                                        <div class="text-muted">{{ $p->jenis_kelamin_text }}</div>
                                    </div>
                                </td>
                                <td>
                                    <span class="badge bg-{{ $p->golongan_darah === '-' ? 'secondary' : 'danger' }}">
                                        {{ $p->golongan_darah }}
                                    </span>
                                </td>
                                <td>{{ $p->no_telp }}</td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        <a href="{{ route('admin.patients.show', $p) }}" 
                                           class="btn btn-outline-info" title="Detail">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a href="{{ route('admin.patients.edit', $p) }}" 
                                           class="btn btn-outline-warning" title="Edit">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <form action="{{ route('admin.patients.destroy', $p) }}" 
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

            <!-- Pagination Bawaan Laravel (Bukan DataTables) -->
            <div class="mt-3 d-flex justify-content-between align-items-center">
                <div class="small text-muted">
                    Menampilkan {{ $patients->firstItem() ?? 0 }} - {{ $patients->lastItem() ?? 0 }} dari {{ $patients->total() }} data
                </div>
                <div>
                    {{ $patients->links('pagination::bootstrap-5') }}
                </div>
            </div>
        @endif
    </div>
</div>

@endsection

@push('scripts')
<script>
    $(document).ready(() => {
        // Konfirmasi Hapus Pasien
        $('.btn-delete').on('click', function(e) {
            e.preventDefault();
            const form = $(this).closest('form');
            Swal.fire({
                title: 'Yakin hapus pasien?',
                text: 'Data pasien akan dihapus (soft delete).',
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