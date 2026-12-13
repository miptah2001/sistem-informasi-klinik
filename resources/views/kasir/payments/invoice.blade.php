@extends('layouts.admin')

@section('title', 'Invoice')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('kasir.payments') }}">Pembayaran</a></li>
    <li class="breadcrumb-item active">Invoice</li>
@endsection

@section('content')

<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h4 class="fw-bold mb-1">Invoice {{ $payment->no_invoice }}</h4>
        <p class="text-muted small mb-0">Pembayaran berhasil diproses</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('kasir.payments.invoice-pdf', $payment) }}" class="btn btn-danger" target="_blank">
            <i class="bi bi-file-pdf me-1"></i> PDF
        </a>
        <a href="{{ route('kasir.payments.receipt', ['payment' => $payment, 'size' => 80]) }}" class="btn btn-secondary" target="_blank">
            <i class="bi bi-receipt me-1"></i> Struk 80mm
        </a>
        <a href="{{ route('kasir.payments.receipt', ['payment' => $payment, 'size' => 58]) }}" class="btn btn-outline-secondary" target="_blank">
            <i class="bi bi-receipt me-1"></i> Struk 58mm
        </a>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-8 mx-auto">
        <div class="card">
            <div class="card-body p-4">
                {{-- HEADER --}}
                <div class="text-center border-bottom pb-3 mb-4">
                    <h4 class="fw-bold mb-1">{{ config('clinic.name') }}</h4>
                    <p class="small text-muted mb-0">{{ config('clinic.address') }}</p>
                    <p class="small text-muted mb-0">Telp: {{ config('clinic.phone') }}</p>
                </div>

                <div class="d-flex justify-content-between mb-4">
                    <div>
                        <div class="small text-muted">Kepada:</div>
                        <div class="fw-bold">{{ $payment->patient->nama_lengkap }}</div>
                        <div class="small">{{ $payment->patient->no_rm }}</div>
                        <div class="small text-muted">{{ $payment->patient->no_telp }}</div>
                    </div>
                    <div class="text-end">
                        <div class="fw-bold">INVOICE</div>
                        <div class="small">{{ $payment->no_invoice }}</div>
                        <div class="small text-muted">{{ $payment->tanggal_bayar?->format('d F Y H:i') ?? '-' }}</div>
                    </div>
                </div>

                <table class="table table-sm">
                    <thead class="bg-light">
                        <tr>
                            <th>Item</th>
                            <th width="60" class="text-center">Qty</th>
                            <th width="120" class="text-end">Harga</th>
                            <th width="120" class="text-end">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($payment->details as $d)
                            <tr>
                                <td class="small">{{ $d->nama_item }}</td>
                                <td class="text-center">{{ $d->qty }}</td>
                                <td class="text-end small">Rp {{ number_format($d->harga, 0, ',', '.') }}</td>
                                <td class="text-end small">Rp {{ number_format($d->subtotal, 0, ',', '.') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr>
                            <th colspan="3" class="text-end small">Subtotal</th>
                            <th class="text-end small">Rp {{ number_format($payment->subtotal, 0, ',', '.') }}</th>
                        </tr>
                        @if($payment->diskon > 0)
                            <tr>
                                <th colspan="3" class="text-end small">Diskon</th>
                                <th class="text-end small text-danger">- Rp {{ number_format($payment->diskon, 0, ',', '.') }}</th>
                            </tr>
                        @endif
                        @if($payment->pajak > 0)
                            <tr>
                                <th colspan="3" class="text-end small">Pajak</th>
                                <th class="text-end small">+ Rp {{ number_format($payment->pajak, 0, ',', '.') }}</th>
                            </tr>
                        @endif
                        <tr class="border-top-2">
                            <th colspan="3" class="text-end">TOTAL</th>
                            <th class="text-end text-primary fs-5">Rp {{ number_format($payment->total, 0, ',', '.') }}</th>
                        </tr>
                    </tfoot>
                </table>

                <div class="row mt-4">
                    <div class="col-6">
                        <div class="small text-muted">Metode Bayar</div>
                        <div class="fw-semibold">{{ $payment->metode_label }}</div>
                    </div>
                    <div class="col-6 text-end">
                        <div class="small text-muted">Kasir</div>
                        <div class="fw-semibold">{{ $payment->kasir->name ?? '-' }}</div>
                    </div>
                </div>

                @if($payment->catatan)
                    <div class="alert alert-light mt-3 mb-0">
                        <div class="small"><strong>Catatan:</strong> {{ $payment->catatan }}</div>
                    </div>
                @endif

                <div class="text-center mt-4 pt-3 border-top">
                    <p class="small text-muted mb-0">Terima kasih atas kunjungan Anda</p>
                    <p class="small text-muted">Semoga lekas sembuh 🙏</p>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection