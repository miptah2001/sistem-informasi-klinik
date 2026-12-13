@extends('layouts.admin')

@section('title', 'Activity Log')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item active">Activity Log</li>
@endsection

@section('content')

<x-page-header title="Activity Log" subtitle="Riwayat aktivitas user di sistem" />

{{-- FILTER --}}
<div class="card mb-3">
    <div class="card-body">
        <form method="GET" class="row g-2">
            <div class="col-md-3">
                <input type="date" name="tanggal" class="form-control form-control-sm" value="{{ request('tanggal') }}">
            </div>
            <div class="col-md-3">
                <select name="user_id" class="form-select form-select-sm">
                    <option value="">-- Semua User --</option>
                    @foreach($users as $u)
                        <option value="{{ $u->id }}" {{ request('user_id') == $u->id ? 'selected' : '' }}>{{ $u->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <select name="action" class="form-select form-select-sm">
                    <option value="">-- Semua Aksi --</option>
                    @foreach(['create','update','delete','login','logout'] as $a)
                        <option value="{{ $a }}" {{ request('action') == $a ? 'selected' : '' }}>{{ ucfirst($a) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <button class="btn btn-primary btn-sm w-100" style="background-color: #00BFA6; border-color: #00BFA6;">
                    <i class="bi bi-filter me-1"></i> Filter
                </button>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body">
        @if($logs->isEmpty())
            <x-empty-state icon="clock-history" title="Belum ada log" message="Aktivitas akan tercatat otomatis." />
        @else
            <!-- Gunakan table-responsive agar tabel rapi dan bisa di-scroll -->
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th width="160">Waktu</th>
                            <th>User</th>
                            <th>Aksi</th>
                            <th>Model</th>
                            <th>Deskripsi</th>
                            <th>IP</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($logs as $log)
                            <tr>
                                <td class="small">{{ $log->created_at->format('d/m/Y H:i:s') }}</td>
                                <td>
                                    <div class="small fw-semibold">{{ $log->user->name ?? 'System' }}</div>
                                    <div class="text-muted" style="font-size: .7rem;">{{ $log->user->email ?? '-' }}</div>
                                </td>
                                <td><span class="badge bg-{{ $log->action_badge }}">{{ ucfirst($log->action) }}</span></td>
                                <td class="small">{{ $log->model ? class_basename($log->model) : '-' }}</td>
                                <td class="small">{{ Str::limit($log->description, 80) }}</td>
                                <td class="small text-muted">{{ $log->ip_address }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Pagination Bawaan Laravel (Bukan DataTables) -->
            <div class="mt-3 d-flex justify-content-between align-items-center">
                <div class="small text-muted">
                    Menampilkan {{ $logs->firstItem() ?? 0 }} - {{ $logs->lastItem() ?? 0 }} dari {{ $logs->total() }} data
                </div>
                <div>
                    {{ $logs->links('pagination::bootstrap-5') }}
                </div>
            </div>
        @endif
    </div>
</div>

@endsection