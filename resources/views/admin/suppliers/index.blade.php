@extends('layouts.admin')
@section('title', 'Data Supplier')

@section('content')
<x-page-header title="Data Supplier" subtitle="Kelola data pemasok obat">
    <x-slot:actions>
        <a href="{{ route('admin.suppliers.create') }}" class="btn btn-primary" style="background-color: #00BFA6; border-color: #00BFA6;">
            <i class="bi bi-plus-lg"></i> Tambah Supplier
        </a>
    </x-slot:actions>
</x-page-header>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Supplier</th>
                        <th>Contact Person</th>
                        <th>Telepon / Email</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($suppliers as $i => $s)
                    <tr>
                        <td>{{ $suppliers->firstItem() + $i }}</td>
                        <td class="fw-semibold">{{ $s->nama }}</td>
                        <td>{{ $s->contact_person ?? '-' }}</td>
                        <td>
                            <div class="small"><i class="bi bi-telephone"></i> {{ $s->telepon ?? '-' }}</div>
                            <div class="small text-muted"><i class="bi bi-envelope"></i> {{ $s->email ?? '-' }}</div>
                        </td>
                        <td>
                            <div class="btn-group btn-group-sm">
                                <a href="{{ route('admin.suppliers.edit', $s) }}" class="btn btn-warning"><i class="bi bi-pencil"></i></a>
                                <form action="{{ route('admin.suppliers.destroy', $s) }}" method="POST" class="d-inline form-delete">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-danger btn-delete"><i class="bi bi-trash"></i></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="text-center text-muted py-4">Belum ada data supplier.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-3">{{ $suppliers->links('pagination::bootstrap-5') }}</div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $('.btn-delete').on('click', function(e) {
        e.preventDefault();
        const form = $(this).closest('form');
        Swal.fire({ title: 'Hapus supplier?', icon: 'warning', showCancelButton: true, confirmButtonColor: '#dc3545', confirmButtonText: 'Ya, Hapus', cancelButtonText: 'Batal' })
            .then(r => { if (r.isConfirmed) form.submit(); });
    });
</script>
@endpush