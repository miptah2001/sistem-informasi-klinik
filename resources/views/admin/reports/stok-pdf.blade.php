<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Stok</title>
    <style>
        body { font-family: sans-serif; font-size: 10px; }
        .header { text-align: center; border-bottom: 2px solid #000; padding-bottom: 8px; margin-bottom: 10px; }
        .header h2 { margin: 0; font-size: 16px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #333; padding: 4px 6px; }
        th { background: #3b82f6; color: white; }
        .footer { text-align: center; margin-top: 15px; font-size: 9px; color: #666; }
        .text-end { text-align: right; }
    </style>
</head>
<body>
    <div class="header">
        <h2>{{ config('clinic.name') }}</h2>
        <p>{{ config('clinic.address') }} | Telp: {{ config('clinic.phone') }}</p>
        <p style="font-size: 12px; font-weight: bold;">LAPORAN STOK OBAT</p>
    </div>
    <table>
        <thead>
            <tr>
                <th width="25">No</th>
                <th>Kode</th>
                <th>Nama Obat</th>
                <th>Kategori</th>
                <th>Stok</th>
                <th class="text-end">Harga Beli</th>
                <th class="text-end">Harga Jual</th>
                <th>Expired</th>
            </tr>
        </thead>
        <tbody>
            @foreach($medicines as $i => $m)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $m->kode }}</td>
                    <td>{{ $m->nama }}</td>
                    <td>{{ $m->category->nama ?? '-' }}</td>
                    <td>{{ $m->stok }} {{ $m->satuan }}</td>
                    <td class="text-end">Rp {{ number_format($m->harga_beli, 0, ',', '.') }}</td>
                    <td class="text-end">Rp {{ number_format($m->harga_jual, 0, ',', '.') }}</td>
                    <td>{{ $m->expired_date?->format('d/m/Y') ?? '-' }}</td>
                </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <th colspan="4" style="text-align:right;">TOTAL</th>
                <th>{{ $stats['total_item'] }} item</th>
                <th colspan="3" style="text-align:right;">Rp {{ number_format($stats['total_nilai_stok'], 0, ',', '.') }}</th>
            </tr>
        </tfoot>
    </table>
    <div class="footer">Dicetak: {{ now()->format('d/m/Y H:i') }}</div>
</body>
</html>