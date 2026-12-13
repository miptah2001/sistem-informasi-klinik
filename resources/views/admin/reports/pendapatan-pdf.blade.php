<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Pendapatan</title>
    <style>
        body { font-family: sans-serif; font-size: 10px; }
        .header { text-align: center; border-bottom: 2px solid #000; padding-bottom: 8px; margin-bottom: 10px; }
        .header h2 { margin: 0; font-size: 16px; }
        .header p { margin: 2px 0; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #333; padding: 4px 6px; }
        th { background: #10b981; color: white; }
        .summary { display: flex; justify-content: space-between; background: #f0fdf4; padding: 10px; margin-bottom: 10px; border-radius: 5px; }
        .summary div { flex: 1; text-align: center; }
        .summary strong { display: block; font-size: 12px; }
        .footer { text-align: center; margin-top: 15px; font-size: 9px; color: #666; }
    </style>
</head>
<body>
    <div class="header">
        <h2>{{ config('clinic.name') }}</h2>
        <p>{{ config('clinic.address') }} | Telp: {{ config('clinic.phone') }}</p>
        <p style="font-size: 12px; font-weight: bold;">LAPORAN PENDAPATAN</p>
        <p>Periode: {{ \Carbon\Carbon::parse($startDate)->format('d/m/Y') }} - {{ \Carbon\Carbon::parse($endDate)->format('d/m/Y') }}</p>
    </div>

    <div class="summary">
        <div><small>Total Transaksi</small><strong>{{ $stats['total_transaksi'] }}</strong></div>
        <div><small>Total Pendapatan</small><strong>Rp {{ number_format($stats['total_pendapatan'], 0, ',', '.') }}</strong></div>
    </div>

    <table>
        <thead>
            <tr>
                <th width="25">No</th>
                <th>No. Invoice</th>
                <th>Tanggal</th>
                <th>Pasien</th>
                <th>Poliklinik</th>
                <th>Metode</th>
                <th class="text-end" style="text-align:right;">Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach($payments as $i => $p)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $p->no_invoice }}</td>
                    <td>{{ $p->tanggal_bayar->format('d/m/Y') }}</td>
                    <td>{{ $p->patient->nama_lengkap ?? '-' }}</td>
                    <td>{{ $p->registration->poliklinik->nama ?? '-' }}</td>
                    <td>{{ $p->metode_label }}</td>
                    <td style="text-align:right;">Rp {{ number_format($p->total, 0, ',', '.') }}</td>
                </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <th colspan="6" style="text-align:right;">TOTAL</th>
                <th style="text-align:right; background: #10b981;">Rp {{ number_format($stats['total_pendapatan'], 0, ',', '.') }}</th>
            </tr>
        </tfoot>
    </table>
    <div class="footer">
        Dicetak: {{ now()->format('d/m/Y H:i') }}
    </div>
</body>
</html>