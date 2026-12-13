@extends('layouts.admin')

@section('title', 'Proses Pembayaran')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('kasir.payments') }}">Pembayaran</a></li>
    <li class="breadcrumb-item active">{{ $payment->no_invoice }}</li>
@endsection

@section('content')

<x-page-header 
    title="Proses Pembayaran"
    subtitle="{{ $payment->no_invoice }}" />

<div class="row g-3">
    {{-- INVOICE DETAIL --}}
    <div class="col-lg-7">
        <div class="card">
            <div class="card-body">
                <h6 class="fw-bold mb-3"><i class="bi bi-receipt me-1"></i> Rincian Tagihan</h6>

                {{-- INFO PASIEN --}}
                <div class="alert alert-light mb-3">
                    <div class="row">
                        <div class="col-6">
                            <div class="small text-muted">Pasien</div>
                            <div class="fw-semibold">{{ $payment->patient->nama_lengkap }}</div>
                            <div class="small text-muted">{{ $payment->patient->no_rm }}</div>
                        </div>
                        <div class="col-6">
                            <div class="small text-muted">Poli / Dokter</div>
                            <div class="fw-semibold">{{ $payment->registration->poliklinik->nama ?? '-' }}</div>
                            <div class="small text-muted">{{ $payment->registration->doctor->user->name ?? '-' }}</div>
                        </div>
                    </div>
                </div>

                {{-- ITEMS --}}
                <table class="table table-sm mb-0">
                    <thead>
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
                                <td>
                                    <div class="fw-semibold small">{{ $d->nama_item }}</div>
                                    <span class="badge bg-light text-dark" style="font-size: .7rem;">
                                        {{ ucfirst($d->item_type) }}
                                    </span>
                                </td>
                                <td class="text-center">{{ $d->qty }}</td>
                                <td class="text-end small">Rp {{ number_format($d->harga, 0, ',', '.') }}</td>
                                <td class="text-end small fw-semibold">Rp {{ number_format($d->subtotal, 0, ',', '.') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr class="border-top-2">
                            <th colspan="3" class="text-end">Subtotal</th>
                            <th class="text-end">Rp {{ number_format($payment->subtotal, 0, ',', '.') }}</th>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>

    {{-- FORM PEMBAYARAN --}}
    <div class="col-lg-5">
        <form action="{{ route('kasir.payments.store', $payment) }}" method="POST" id="paymentForm">
            @csrf

            <div class="card">
                <div class="card-body">
                    <h6 class="fw-bold mb-3"><i class="bi bi-cash-coin me-1"></i> Pembayaran</h6>

                    {{-- DISKON --}}
                    <div class="mb-2">
                        <label class="form-label small fw-semibold">Diskon</label>
                        <div class="input-group input-group-sm">
                            <span class="input-group-text">Rp</span>
                            <input type="number" name="diskon" id="diskon" class="form-control" value="{{ old('diskon', 0) }}" min="0">
                        </div>
                    </div>

                    {{-- PAJAK --}}
                    <div class="mb-2">
                        <label class="form-label small fw-semibold">Pajak</label>
                        <div class="input-group input-group-sm">
                            <span class="input-group-text">Rp</span>
                            <input type="number" name="pajak" id="pajak" class="form-control" value="{{ old('pajak', 0) }}" min="0">
                        </div>
                    </div>

                    <hr>

                    {{-- TOTAL --}}
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span class="fw-semibold">TOTAL</span>
                        <h3 class="fw-bold mb-0 text-primary" id="totalDisplay">Rp 0</h3>
                        <input type="hidden" id="totalInput" value="{{ $payment->subtotal }}">
                    </div>

                    {{-- METODE BAYAR --}}
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Metode Bayar <span class="text-danger">*</span></label>
                        <div class="row g-2">
                            @foreach(['cash' => 'Tunai', 'debit' => 'Debit', 'qris' => 'QRIS', 'transfer' => 'Transfer'] as $val => $label)
                                <div class="col-6">
                                    <input type="radio" class="btn-check" name="metode_bayar" 
                                           id="metode_{{ $val }}" value="{{ $val }}" 
                                           {{ old('metode_bayar', 'cash') == $val ? 'checked' : '' }} required>
                                    <label class="btn btn-outline-primary w-100 btn-sm" for="metode_{{ $val }}">
                                        {{ $label }}
                                    </label>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    {{-- JUMLAH BAYAR (khusus cash) --}}
                    <div class="mb-3" id="jumlahBayarGroup">
                        <label class="form-label fw-semibold">Jumlah Bayar <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text">Rp</span>
                            <input type="number" name="jumlah_bayar" id="jumlahBayar" 
                                   class="form-control form-control-lg text-end fw-bold" 
                                   value="{{ old('jumlah_bayar') }}" required>
                        </div>
                        <div class="d-flex gap-1 mt-2 flex-wrap">
                            @foreach([50000, 100000, 200000, 500000] as $nominal)
                                <button type="button" class="btn btn-sm btn-outline-secondary quick-amount" data-amount="{{ $nominal }}">
                                    {{ number_format($nominal, 0, ',', '.') }}
                                </button>
                            @endforeach
                            <button type="button" class="btn btn-sm btn-outline-primary quick-amount" data-amount="exact">
                                Uang Pas
                            </button>
                        </div>
                    </div>

                    {{-- KEMBALIAN --}}
                    <div class="alert alert-info mb-3 d-none" id="kembalianBox">
                        <div class="d-flex justify-content-between">
                            <span>Kembalian</span>
                            <span class="fw-bold" id="kembalianDisplay">Rp 0</span>
                        </div>
                    </div>

                    {{-- CATATAN --}}
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Catatan</label>
                        <input type="text" name="catatan" class="form-control form-control-sm" value="{{ old('catatan') }}" placeholder="Opsional...">
                    </div>

                    {{-- SUBMIT --}}
                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-success btn-lg" id="btnProses">
                            <i class="bi bi-check-circle me-1"></i> Proses Pembayaran
                        </button>
                        <a href="{{ route('kasir.payments') }}" class="btn btn-outline-secondary">Batal</a>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

@endsection

@push('scripts')
<script>
    const subtotal = {{ $payment->subtotal }};

    function hitungTotal() {
        const diskon = parseFloat($('#diskon').val()) || 0;
        const pajak = parseFloat($('#pajak').val()) || 0;
        const total = subtotal - diskon + pajak;
        $('#totalDisplay').text('Rp ' + total.toLocaleString('id-ID'));
        $('#totalInput').val(total);
        $('#jumlahBayar').attr('min', total);
        hitungKembalian();
        return total;
    }

    function hitungKembalian() {
        const total = parseFloat($('#totalInput').val()) || 0;
        const bayar = parseFloat($('#jumlahBayar').val()) || 0;
        const kembalian = bayar - total;

        if (bayar > 0) {
            $('#kembalianBox').removeClass('d-none');
            const display = kembalian >= 0 
                ? 'Rp ' + kembalian.toLocaleString('id-ID')
                : '(Kurang: Rp ' + Math.abs(kembalian).toLocaleString('id-ID') + ')';
            $('#kembalianDisplay').text(display);
            $('#kembalianBox').toggleClass('alert-info', kembalian >= 0)
                              .toggleClass('alert-danger', kembalian < 0);
            $('#btnProses').prop('disabled', kembalian < 0);
        } else {
            $('#kembalianBox').addClass('d-none');
            $('#btnProses').prop('disabled', false);
        }
    }

    $(document).ready(() => {
        hitungTotal();
        $('#diskon, #pajak').on('input', hitungTotal);
        $('#jumlahBayar').on('input', hitungKembalian);

        $('.quick-amount').on('click', function() {
            const amount = $(this).data('amount');
            if (amount === 'exact') {
                $('#jumlahBayar').val($('#totalInput').val());
            } else {
                const current = parseFloat($('#jumlahBayar').val()) || 0;
                $('#jumlahBayar').val(current + amount);
            }
            hitungKembalian();
        });

        // Hide jumlah bayar untuk non-cash
        $('input[name="metode_bayar"]').on('change', function() {
            const metode = $(this).val();
            if (metode === 'cash') {
                $('#jumlahBayarGroup').show();
            } else {
                $('#jumlahBayarGroup').show(); // tetap tampil
                $('#jumlahBayar').val($('#totalInput').val()); // auto-set
                hitungKembalian();
            }
        });

        // Konfirmasi submit
        $('#paymentForm').on('submit', function(e) {
            e.preventDefault();
            const form = this;
            const total = $('#totalDisplay').text();
            Swal.fire({
                title: 'Proses pembayaran?',
                html: `Total tagihan: <strong>${total}</strong>`,
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Ya, Proses',
                cancelButtonText: 'Batal',
            }).then(r => { if (r.isConfirmed) form.submit(); });
        });
    });
</script>
@endpush