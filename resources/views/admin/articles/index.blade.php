@extends('layouts.admin')

@section('title', 'Artikel')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item active">Artikel</li>
@endsection

@section('content')

<x-page-header title="Artikel" subtitle="Kelola artikel kesehatan">
    <x-slot:actions>
        <a href="{{ route('admin.articles.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg me-1"></i> Tambah Artikel
        </a>
    </x-slot:actions>
</x-page-header>

<div class="card">
    <div class="card-body">
        @if($articles->isEmpty())
            <x-empty-state icon="newspaper" title="Belum ada artikel" />
        @else
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th width="60">No</th>
                            <th>Judul</th>
                            <th>Kategori</th>
                            <th>Author</th>
                            <th>Status</th>
                            <th>Views</th>
                            <th width="140">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($articles as $i => $a)
                            <tr>
                                <td>{{ $articles->firstItem() + $i }}</td>
                                <td>
                                    <div class="fw-semibold">{{ Str::limit($a->judul, 60) }}</div>
                                    <div class="small text-muted">{{ $a->published_at?->format('d M Y') ?? 'Draft' }}</div>
                                </td>
                                <td><span class="badge bg-info">{{ $a->kategori }}</span></td>
                                <td class="small">{{ $a->author->name ?? '-' }}</td>
                                <td>
                                    <span class="badge bg-{{ $a->status === 'published' ? 'success' : 'secondary' }}">
                                        {{ ucfirst($a->status) }}
                                    </span>
                                </td>
                                <td>{{ $a->views }}</td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        <a href="{{ route('public.artikel.detail', $a->slug) }}" target="_blank" class="btn btn-outline-info">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a href="{{ route('admin.articles.edit', $a) }}" class="btn btn-outline-warning">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <form action="{{ route('admin.articles.destroy', $a) }}" method="POST" class="d-inline form-delete">
                                            @csrf @method('DELETE')
                                            <button class="btn btn-outline-danger btn-delete"><i class="bi bi-trash"></i></button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="mt-3">{{ $articles->links() }}</div>
        @endif
    </div>
</div>

@endsection

@push('scripts')
<script>
    $('.btn-delete').on('click', function(e) {
        e.preventDefault();
        const form = $(this).closest('form');
        Swal.fire({ title: 'Hapus artikel?', icon: 'warning', showCancelButton: true,
            confirmButtonColor: '#dc3545', confirmButtonText: 'Ya, Hapus', cancelButtonText: 'Batal' })
            .then(r => { if (r.isConfirmed) form.submit(); });
    });
</script>
@endpush