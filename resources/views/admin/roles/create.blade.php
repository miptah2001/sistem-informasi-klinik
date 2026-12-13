@extends('layouts.admin')
@section('title', 'Tambah Role')

@section('content')
<x-page-header title="Tambah Role" />

<form action="{{ route('admin.roles.store') }}" method="POST">
    @csrf
    <div class="card mb-3">
        <div class="card-body">
            <label class="fw-bold mb-2">Nama Role</label>
            <input type="text" name="name" class="form-control" required placeholder="Contoh: manajer">
        </div>
    </div>

    <div class="card mb-3">
        <div class="card-body">
            <h6 class="fw-bold mb-3">Hak Akses (Permissions)</h6>
            <div class="row g-3">
                @foreach($permissions as $group => $perms)
                <div class="col-md-4">
                    <div class="border rounded p-3 h-100">
                        <h6 class="text-capitalize text-primary border-bottom pb-2 mb-2">{{ $group }}</h6>
                        @foreach($perms as $perm)
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="permissions[]" value="{{ $perm->name }}" id="perm-{{ $perm->id }}">
                            <label class="form-check-label" for="perm-{{ $perm->id }}">{{ $perm->name }}</label>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    <button type="submit" class="btn btn-primary" style="background-color: #00BFA6; border-color: #00BFA6;">Simpan Role</button>
    <a href="{{ route('admin.roles.index') }}" class="btn btn-secondary">Batal</a>
</form>
@endsection