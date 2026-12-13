@extends('layouts.admin')

@section('title', 'Detail Resep')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('apoteker.prescriptions') }}">Resep</a></li>
    <li class="breadcrumb-item active">{{ $prescription->kode_resep }}</li>
@endsection

@section('content')

<x-page-header title="Detail Resep" subtitle="{{ $prescription->kode_resep }}">
    <x-slot:actions>
        <a href="{{ route('apoteker.prescriptions') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
    </x-slot:actions>
</x-page-header>

<div class="row g-3">
    <div class="col-lg-8">
        {{-- INFO PASIEN --}}
        <div class="card">
            <div class="card-body">
                <h6 class="fw-bold mb-3">Info Pasien</h6>
                <table class="table table-sm mb-0">
                    <tr><th width="180">Nama</th><td>{{ $prescription->medicalRecord->patient->nama_lengkap }}</td></tr>
                    <tr><th>No. RM</th><td>{{ $prescription->medicalRecord->patient->no_rm }}</td></tr>
                    <tr><th>Umur / JK</th><td>{{ $prescription->medicalRecord->patient->umur }} th / {{ $prescription->medicalRecord->patient->jenis_kelamin_text }}</td></tr>
                    <tr><th>Dokter</th><td>{{ $prescription->medicalRecord->doctor->user->name }}</td></tr>
                    <tr><th>Diagnosa</th><td>{{ $prescription->medicalRecord->diagnosa }}</td></tr>
                    @if($prescription->medicalRecord->patient->alergi)
                        <tr><th class="text-danger">⚠️ Alergi</th><td class="text-danger fw-bold">{{ $prescription->medicalRecord->patient->alergi }}</td></tr>
                    @endif
                </table>
            </div>
        </div>

        {{-- DAFTAR OBAT --}}
        <div class="card mt-3">
            <div class="card-body">
                <h6 class="fw-bold mb-3">Daftar Obat</h6>
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead>
                            <tr>
                                <th>Obat</th>
                                <th>Jumlah</th>
                                <th>Aturan Pakai</th>
                                <th>Harga</th>
                                <th>Subtotal</th>
                                <th>Stok</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($prescription->items as $item)
                                <tr>
                                    <td>
                                        <div class="fw-semibold">{{ $item->medicine->nama }}</div>
                                        <div class="small text-muted">{{ $item->medicine->kode }}</div>
                                    </td>
                                    <td><span class="badge bg-primary">{{ $item->jumlah }}</span></td>
                                    <td class="small">{{ $item->aturan_pakai }}</td>
                                    <td class="small">Rp {{ number_format($item->harga_satuan, 0, ',', '.') }}</td>
                                    <td class="small">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                                    <td>
                                        @if($item->medicine->stok < $item->jumlah)
                                            <span class="badge bg-danger">{{ $item->medicine->stok }} ⚠️</span>
                                        @else
                                            <span class="badge bg-success">{{ $item->medicine->stok }}</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr>
                                <th colspan="4" class="text-end">TOTAL</th>
                                <th colspan="2">Rp {{ number_format($prescription->total, 0, ',', '.') }}</th>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                @if($prescription->catatan)
                    <div class="alert alert-info mt-3 mb-0">
                        <strong>Catatan Dokter:</strong> {{ $prescription->catatan }}
                    </div>
                @endif
            </div>
        </div>
    </div>

    {{-- ACTIONS --}}
    <div class="col-lg-4">
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between mb-3">
                    <span class="text-muted">Status</span>
                    <span class="badge bg-{{ $prescription->status_badge }} fs-6">{{ ucfirst($prescription->status) }}</span>
                </div>

                <div class="d-grid gap-2">
                    @if($prescription->status === 'pending')
                        <form action="{{ route('apoteker.prescriptions.process', $prescription) }}" method="POST" class="form-process">
                            @csrf
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="bi bi-box-seam me-1"></i> Proses & Siapkan Obat
                            </button>
                        </form>
                        <div class="small text-muted text-center">
                            <i class="bi bi-info-circle"></i> Stok akan otomatis dikurangi
                        </div>
                    @elseif($prescription->status === 'disiapkan')
                        <form action="{{ route('apoteker.prescriptions.finish', $prescription) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-success w-100">
                                <i class="bi bi-check2-circle me-1"></i> Obat Siap Diambil
                            </button>
                        </form>
                    @elseif($prescription->status === 'selesai')
                        <form action="{{ route('apoteker.prescriptions.pickup', $prescription) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-info w-100">
                                <i class="bi bi-check-all me-1"></i> Tandai Sudah Diambil
                            </button>
                        </form>
                    @else
                        <div class="alert alert-success mb-0 text-center">
                            <i class="bi bi-check-circle-fill me-1"></i> Resep Selesai
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
    $('.form-process').on('submit', function(e) {
        e.preventDefault();
        const form = this;
        Swal.fire({
            title: 'Proses resep?',
            text: 'Stok obat akan otomatis dikurangi.',
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Ya, Proses',
            cancelButtonText: 'Batal',
        }).then(r => { if (r.isConfirmed) form.submit(); });
    });
</script>
@endpush