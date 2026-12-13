<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Kunjungan</title>
    <style>
        body { font-family: sans-serif; font-size: 10px; }
        .header { text-align: center; border-bottom: 2px solid #000; padding-bottom: 8px; margin-bottom: 10px; }
        .header h2 { margin: 0; font-size: 16px; }
        .header p { margin: 2px 0; font-size: 10px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #333; padding: 4px 6px; text-align: left; }
        th { background: #3b82f6; color: white; font-size: 10px; }
        tbody tr:nth-child(even) { background: #f5f5f5; }
        .footer { text-align: center; margin-top: 15px; font-size: 9px; color: #666; }
    </style>
</head>
<body>
    <div class="header">
        <h2>{{ config('clinic.name') }}</h2>
        <p>{{ config('clinic.address') }} | Telp: {{ config('clinic.phone') }}</p>
        <p style="font-size: 12px; font-weight: bold; margin-top: 5px;">LAPORAN KUNJUNGAN</p>
        <p>Periode: {{ \Carbon\Carbon::parse($filters['start_date'])->format('d/m/Y') }} - {{ \Carbon\Carbon::parse($filters['end_date'])->format('d/m/Y') }}</p>
    </div>
    <table>
        <thead>
            <tr>
                <th width="30">No</th>
                <th>No. Registrasi</th>
                <th>Tanggal</th>
                <th>Pasien</th>
                <th>No. RM</th>
                <th>Dokter</th>
                <th>Poliklinik</th>
                <th>Jenis</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($registrations as $i => $r)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $r->no_registrasi }}</td>
                    <td>{{ $r->tanggal_kunjungan->format('d/m/Y') }}</td>
                    <td>{{ $r->patient->nama_lengkap ?? '-' }}</td>
                    <td>{{ $r->patient->no_rm ?? '-' }}</td>
                    <td>{{ $r->doctor->user->name ?? '-' }}</td>
                    <td>{{ $r->poliklinik->nama ?? '-' }}</td>
                    <td>{{ strtoupper($r->jenis_pasien) }}</td>
                    <td>{{ ucfirst($r->status) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
    <div class="footer">
        Dicetak: {{ now()->format('d/m/Y H:i') }} | Total: {{ $registrations->count() }} kunjungan
    </div>
</body>
</html>