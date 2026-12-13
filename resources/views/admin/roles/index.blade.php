@extends('layouts.admin')
@section('title', 'Manajemen Role')

@section('content')
<x-page-header title="Manajemen Role" subtitle="Kelola hak akses pengguna sistem">
    <x-slot:actions>
        <a href="{{ route('admin.roles.create') }}" class="btn btn-primary" style="background-color: #00BFA6; border-color: #00BFA6;">
            <i class="bi bi-plus-lg"></i> Tambah Role
        </a>
    </x-slot:actions>
</x-page-header>

<div class="card">
    <div class="card-body">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Role</th>
                    <th>Jumlah User</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($roles as $i => $role)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td><span class="badge bg-primary fs-6">{{ ucfirst($role->name) }}</span></td>
                    <td>{{ $role->users_count }} User</td>
                    <td>
                        @if(!in_array($role->name, ['superadmin', 'admin', 'pasien']))
                        <a href="{{ route('admin.roles.edit', $role) }}" class="btn btn-sm btn-warning"><i class="bi bi-pencil"></i> Edit</a>
                        @else
                        <span class="text-muted small">Default System</span>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection