@extends('layouts.admin')

@section('title', 'Banner')

@section('content')

<x-page-header title="Banner" subtitle="Kelola banner landing page">
    <x-slot:actions>
        <a href="{{ route('admin.banners.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg me-1"></i> Tambah Banner
        </a>
    </x-slot:actions>
</x-page-header>

<div class="card">
    <div class="card-body">
        @if($banners->isEmpty())
            <x-empty-state icon="image" title="Belum ada banner" />
        @else
            <div class="row g-3">
                @foreach($banners as $b)
                    <div class="col-md-4">
                        <div class="card h-100">
                            @if($b->gambar)
                                <img src="{{ asset('storage/'.$b->gambar) }}" class="card-img-top" 
                                     style="height: 180px; object-fit: cover;">
                            @else
                                <div class="bg-secondary d-flex align-items-center justify-content-center" style="height: 180px;">
                                    <i class="bi bi-image text-white fs-1"></i>
                                </div>
                            @endif
                            <div class="card-body">
                                <div class="d-flex justify-content-between">
                                    <h6 class="fw-bold mb-1">{{ $b->judul }}</h6>
                                    <span class="badge bg-{{ $b->is_active ? 'success' : 'secondary' }}">
                                        {{ $b->is_active ? 'Aktif' : 'Nonaktif' }}
                                    </span>
                                </div>
                                <p class="small text-muted">{{ Str::limit($b->deskripsi, 60) }}</p>
                                <div class="d-flex gap-2">
                                    <a href="{{ route('admin.banners.edit', $b) }}" class="btn btn-sm btn-warning">
                                        <i class="bi bi-pencil"></i> Edit
                                    </a>
                                    <form action="{{ route('admin.banners.destroy', $b) }}" method="POST" class="form-delete">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-sm btn-danger btn-delete"><i class="bi bi-trash"></i></button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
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
        Swal.fire({ title: 'Hapus banner?', icon: 'warning', showCancelButton: true,
            confirmButtonColor: '#dc3545', confirmButtonText: 'Ya, Hapus', cancelButtonText: 'Batal' })
            .then(r => { if (r.isConfirmed) form.submit(); });
    });
</script>
@endpush