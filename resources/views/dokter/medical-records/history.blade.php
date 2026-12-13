@extends('layouts.admin')

@section('title', 'Riwayat Medis')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dokter.antrian') }}">Antrian</a></li>
    <li class="breadcrumb-item active">Riwayat {{ $patient->nama_lengkap }}</li>
@endsection

@section('content')

<x-page-header 
    title="Riwayat Medis — {{ $patient->nama_lengkap }}"
    subtitle="No. RM: {{ $patient->no_rm }} · {{ $patient->umur }} th · {{ $patient->jenis_kelamin_text }}"
    :actions="false" />

@if($patient->alergi)
    <div class="alert alert-danger">
        <i class="bi bi-exclamation-triangle-fill"></i> 
        <strong>Alergi:</strong> {{ $patient->alergi }}
    </div>
@endif

<div class="card">
    <div class="card-body">
        @forelse($records as $r)
            <div class="border-bottom py-3">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <div>
                        <div class="fw-semibold">{{ $r->created_at->format('d F Y, H:i') }}</div>
                        <div class="small text-muted">
                            {{ $r->doctor->user->name }} · {{ $r->registration->poliklinik->nama ?? '-' }}
                        </div>
                    </div>
                    <a href="{{ route('dokter.medical-records.print', $r) }}" 
                       class="btn btn-sm btn-outline-danger" target="_blank">
                        <i class="bi bi-file-pdf"></i> PDF
                    </a>
                </div>

                <table class="table table-sm table-borderless mb-0">
                    <tr>
                        <td width="150" class="text-muted small">Keluhan</td>
                        <td class="small">{{ $r->keluhan_utama }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted small">Diagnosa</td>
                        <td class="small">
                            <strong>{{ $r->diagnosa }}</strong>
                            @if($r->icd10_code)
                                <span class="badge bg-secondary">{{ $r->icd10_code }}</span>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <td class="text-muted small">Vital</td>
                        <td class="small">
                            @if($r->tekanan_darah) TD: {{ $r->tekanan_darah }} · @endif
                            @if($r->suhu) Suhu: {{ $r->suhu }}°C · @endif
                            @if($r->nadi) Nadi: {{ $r->nadi }} · @endif
                            @if($r->berat_badan) BB: {{ $r->berat_badan }}kg · @endif
                            @if($r->tinggi_badan) TB: {{ $r->tinggi_badan }}cm · @endif
                            @if($r->imt) IMT: {{ $r->imt }} @endif
                        </td>
                    </tr>
                    @if($r->prescription)
                        <tr>
                            <td class="text-muted small">Resep</td>
                            <td class="small">
                                @foreach($r->prescription->items as $item)
                                    <span class="badge bg-light text-dark border">
                                        {{ $item->medicine->nama }} ({{ $item->jumlah }})
                                    </span>
                                @endforeach
                            </td>
                        </tr>
                    @endif
                </table>
            </div>
        @empty
            <x-empty-state icon="clipboard-pulse" title="Belum ada riwayat" message="Riwayat medis akan muncul di sini." />
        @endforelse

        <div class="mt-3">{{ $records->links() }}</div>
    </div>
</div>

@endsection