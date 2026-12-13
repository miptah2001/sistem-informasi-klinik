<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Invoice {{ $payment->no_invoice }}</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; color: #333; }
        .header { text-align: center; border-bottom: 3px double #000; padding-bottom: 10px; margin-bottom: 20px; }
        .header h1 { margin: 0; font-size: 20px; }
        .header p { margin: 2px 0; font-size: 11px; }
        .info-table { width: 100%; margin-bottom: 20px; }
        .info-table td { vertical-align: top; padding: 3px 0; }
        table.items { width: 100%; border-collapse: collapse; margin-bottom: 15px; }
        table.items th, table.items td { padding: 8px; border-bottom: 1px solid #ddd; }
        table.items thead { background: #f5f5f5; }
        table.items tfoot th { border-top: 2px solid #000; }
        .text-end { text-align: right; }
        .text-center { text-align: center; }
        .badge { padding: 3px 8px; background: #28a745; color: white; border-radius: 3px; font-size: 10px; }
        .total-row th { font-size: 14px; padding-top: 12px; }
        .footer { text-align: center; margin-top: 30px; padding-top: 15px; border-top: 1px solid #ddd; color: #888; font-size: 11px; }
        .status-paid { color: #28a745; font-weight: bold; font-size: 16px; }
        .status-pending { color: #ffc107; font-weight: bold; font-size: 16px; }
    </style>
</head>
<body>

<div class="header">
    <h1>{{ config('clinic.name') }}</h1>
    <p>{{ config('clinic.address') }}</p>
    <p>Telp: {{ config('clinic.phone') }}</p>
    <p style="margin-top: 10px; font-size: 14px; font-weight: bold;">INVOICE</p>
</div>

<table class="info-table">
    <tr>
        <td width="50%">
            <strong>Kepada:</strong><br>
            {{ $payment->patient->nama_lengkap }}<br>
            {{ $payment->patient->no_rm }}<br>
            {{ $payment->patient->no_telp }}<br>
            {{ $payment->patient->alamat }}
        </td>
        <td width="50%" style="text-align: right;">
            <strong>No. Invoice:</strong> {{ $payment->no_invoice }}<br>
            <strong>Tanggal:</strong> {{ $payment->created_at->format('d/m/Y') }}<br>
            @if($payment->tanggal_bayar)
                <strong>Dibayar:</strong> {{ $payment->tanggal_bayar->format('d/m/Y H:i') }}<br>
            @endif
            <strong>Status:</strong> 
            <span class="{{ $payment->status === 'paid' ? 'status-paid' : 'status-pending' }}">
                {{ $payment->status_label }}
            </span>
        </td>
    </tr>
</table>

<table class="items">
    <thead>
        <tr>
            <th>Item</th>
            <th width="60" class="text-center">Qty</th>
            <th width="100" class="text-end">Harga</th>
            <th width="100" class="text-end">Subtotal</th>
        </tr>
    </thead>
    <tbody>
        @foreach($payment->details as $d)
            <tr>
                <td>
                    {{ $d->nama_item }}
                    <br><small style="color:#888;">{{ ucfirst($d->item_type) }}</small>
                </td>
                <td class="text-center">{{ $d->qty }}</td>
                <td class="text-end">Rp {{ number_format($d->harga, 0, ',', '.') }}</td>
                <td class="text-end">Rp {{ number_format($d->subtotal, 0, ',', '.') }}</td>
            </tr>
        @endforeach
    </tbody>
    <tfoot>
        <tr>
            <th colspan="3" class="text-end">Subtotal</th>
            <th class="text-end">Rp {{ number_format($payment->subtotal, 0, ',', '.') }}</th>
        </tr>
        @if($payment->diskon > 0)
            <tr>
                <th colspan="3" class="text-end">Diskon</th>
                <th class="text-end">- Rp {{ number_format($payment->diskon, 0, ',', '.') }}</th>
            </tr>
        @endif
        @if($payment->pajak > 0)
            <tr>
                <th colspan="3" class="text-end">Pajak</th>
                <th class="text-end">+ Rp {{ number_format($payment->pajak, 0, ',', '.') }}</th>
            </tr>
        @endif
        <tr class="total-row">
            <th colspan="3" class="text-end">TOTAL</th>
            <th class="text-end">Rp {{ number_format($payment->total, 0, ',', '.') }}</th>
        </tr>
        @if($payment->status === 'paid')
            <tr>
                <th colspan="3" class="text-end">Jumlah Bayar</th>
                <th class="text-end">Rp {{ number_format($payment->jumlah_bayar, 0, ',', '.') }}</th>
            </tr>
            <tr>
                <th colspan="3" class="text-end">Kembalian</th>
                <th class="text-end">Rp {{ number_format($payment->kembalian, 0, ',', '.') }}</th>
            </tr>
        @endif
    </tfoot>
</table>

<table class="info-table" style="margin-top: 20px;">
    <tr>
        <td>
            <strong>Metode Bayar:</strong> {{ $payment->metode_label }}<br>
            <strong>Kasir:</strong> {{ $payment->kasir->name ?? '-' }}
        </td>
        <td style="text-align: right;">
            <div style="margin-top: 30px;">
                Hormat kami,<br><br><br>
                <strong>{{ config('clinic.name') }}</strong>
            </div>
        </td>
    </tr>
</table>

<div class="footer">
    <p>Terima kasih atas kunjungan Anda. Semoga lekas sembuh.</p>
    <p>Invoice ini sah dan diproses secara komputerisasi.</p>
</div>

</body>
</html>