<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Struk {{ $payment->no_invoice }}</title>
    <style>
        @page { margin: 0; }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Courier New', monospace;
            font-size: {{ $size == 58 ? '9px' : '11px' }};
            width: {{ $size == 58 ? '58mm' : '80mm' }};
            padding: 2mm;
            color: #000;
        }
        .center { text-align: center; }
        .right { text-align: right; }
        .bold { font-weight: bold; }
        .divider { border-top: 1px dashed #000; margin: 3px 0; }
        .double-divider { border-top: 2px solid #000; margin: 3px 0; }
        table { width: 100%; border-collapse: collapse; }
        td { vertical-align: top; }
        .small { font-size: {{ $size == 58 ? '8px' : '9px' }}; }
        .big { font-size: {{ $size == 58 ? '11px' : '13px' }}; font-weight: bold; }
        .item-name { word-break: break-word; }
        @media print {
            body { margin: 0; }
            .no-print { display: none; }
        }
        .no-print {
            margin-top: 20px; text-align: center; padding: 10px;
        }
    </style>
</head>
<body>

{{-- HEADER --}}
<div class="center">
    <div class="bold" style="font-size: {{ $size == 58 ? '11px' : '13px' }};">{{ config('clinic.name') }}</div>
    <div class="small">{{ config('clinic.address') }}</div>
    <div class="small">Telp: {{ config('clinic.phone') }}</div>
</div>

<div class="divider"></div>

{{-- INFO INVOICE --}}
<table class="small">
    <tr>
        <td>No</td>
        <td class="right">{{ $payment->no_invoice }}</td>
    </tr>
    <tr>
        <td>Tgl</td>
        <td class="right">{{ $payment->tanggal_bayar?->format('d/m/Y H:i') ?? $payment->created_at->format('d/m/Y H:i') }}</td>
    </tr>
    <tr>
        <td>Kasir</td>
        <td class="right">{{ $payment->kasir->name ?? '-' }}</td>
    </tr>
    <tr>
        <td>Pasien</td>
        <td class="right">{{ $payment->patient->nama_lengkap }}</td>
    </tr>
    <tr>
        <td>No. RM</td>
        <td class="right">{{ $payment->patient->no_rm }}</td>
    </tr>
</table>

<div class="divider"></div>

{{-- ITEMS --}}
@foreach($payment->details as $d)
    <div class="item-name">{{ $d->nama_item }}</div>
    <table class="small">
        <tr>
            <td style="width: 40%;">
                {{ $d->qty }} x {{ number_format($d->harga, 0, ',', '.') }}
            </td>
            <td class="right bold" style="width: 60%;">
                {{ number_format($d->subtotal, 0, ',', '.') }}
            </td>
        </tr>
    </table>
@endforeach

<div class="divider"></div>

{{-- TOTAL --}}
<table class="small">
    <tr>
        <td>Subtotal</td>
        <td class="right">{{ number_format($payment->subtotal, 0, ',', '.') }}</td>
    </tr>
    @if($payment->diskon > 0)
        <tr>
            <td>Diskon</td>
            <td class="right">-{{ number_format($payment->diskon, 0, ',', '.') }}</td>
        </tr>
    @endif
    @if($payment->pajak > 0)
        <tr>
            <td>Pajak</td>
            <td class="right">{{ number_format($payment->pajak, 0, ',', '.') }}</td>
        </tr>
    @endif
</table>

<div class="double-divider"></div>
<table>
    <tr class="big">
        <td>TOTAL</td>
        <td class="right">{{ number_format($payment->total, 0, ',', '.') }}</td>
    </tr>
</table>
<div class="double-divider"></div>

@if($payment->status === 'paid')
    <table class="small">
        <tr>
            <td>Bayar ({{ $payment->metode_label }})</td>
            <td class="right">{{ number_format($payment->jumlah_bayar, 0, ',', '.') }}</td>
        </tr>
        <tr>
            <td>Kembalian</td>
            <td class="right">{{ number_format($payment->kembalian, 0, ',', '.') }}</td>
        </tr>
    </table>
@endif

<div class="divider"></div>

{{-- FOOTER --}}
<div class="center small">
    <div class="bold">Terima Kasih</div>
    <div>Semoga Lekas Sembuh</div>
    <div style="margin-top: 5px;">-- {{ config('clinic.name') }} --</div>
    <div style="margin-top: 3px; font-size: 8px;">{{ now()->format('d/m/Y H:i:s') }}</div>
</div>

{{-- PRINT BUTTON (tidak ikut tercetak) --}}
<div class="no-print">
    <button onclick="window.print()" style="padding: 8px 20px; background: #0d6efd; color: white; border: none; border-radius: 5px; cursor: pointer;">
        🖨️ Print Struk
    </button>
    <button onclick="window.close()" style="padding: 8px 20px; background: #6c757d; color: white; border: none; border-radius: 5px; cursor: pointer;">
        Tutup
    </button>
</div>

<script>
    // Auto print saat page load
    window.onload = function() {
        setTimeout(() => window.print(), 300);
    };
</script>

</body>
</html>