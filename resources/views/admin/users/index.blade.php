@extends('layouts.admin')
@section('title', 'Manajemen User')

@section('content')
<x-page-header title="Manajemen User" subtitle="Kelola akun pengguna sistem">
    <x-slot:actions>
        <a href="{{ route('admin.users.create') }}" class="btn btn-primary" style="background-color: #00BFA6; border-color: #00BFA6;">
            <i class="bi bi-plus-lg"></i> Tambah User
        </a>
    </x-slot:actions>
</x-page-header>

<div class="card">
    <div class="card-body">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($users as $user)
                <tr>
                    <td>{{ $user->name }}</td>
                    <td>{{ $user->email }}</td>
                    <td>
                        @foreach($user->roles as $r)
                            <span class="badge bg-primary">{{ $r->name }}</span>
                        @endforeach
                    </td>
                    <td>
                        <span class="badge bg-{{ $user->is_active ? 'success' : 'secondary' }}">
                            {{ $user->is_active ? 'Aktif' : 'Nonaktif' }}
                        </span>
                    </td>
                    <td>
                        <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-sm btn-warning"><i class="bi bi-pencil"></i> Edit</a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        <div class="mt-3">{{ $users->links('pagination::bootstrap-5')}}</div>
    </div>
</div>
@endsection