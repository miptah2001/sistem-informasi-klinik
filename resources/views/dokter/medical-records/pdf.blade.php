<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Rekam Medis</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; color: #333; }
        .header { text-align: center; border-bottom: 3px double #000; padding-bottom: 10px; margin-bottom: 20px; }
        .header h1 { margin: 0; font-size: 18px; }
        .header p { margin: 2px 0; font-size: 11px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 15px; }
        td, th { padding: 6px 8px; vertical-align: top; }
        .info-table td:first-child { width: 30%; font-weight: bold; }
        .info-table td:nth-child(2) { width: 2%; }
        .info-table td:nth-child(3) { width: 30%; font-weight: bold; }
        .info-table td:nth-child(4) { width: 38%; }
        .section { background: #f0f0f0; padding: 6px 10px; font-weight: bold; margin: 15px 0 10px; }
        .box { border: 1px solid #ccc; padding: 8px; min-height: 30px; }
        .signature { margin-top: 40px; text-align: right; }
        .signature p { margin: 3px 0; }
    </style>
</head>
<body>

<div class="header">
    <h1>{{ config('clinic.name') }}</h1>
    <p>{{ config('clinic.address') }}</p>
    <p>Telp: {{ config('clinic.phone') }}</p>
    <p style="font-size: 14px; font-weight: bold; margin-top: 8px;">REKAM MEDIS PASIEN</p>
</div>

<table class="info-table">
    <tr>
        <td>No. RM</td><td>:</td><td>{{ $record->patient->no_rm }}</td>
        <td>Tanggal: {{ $record->created_at->format('d/m/Y H:i') }}</td>
    </tr>
    <tr>
        <td>Nama Pasien</td><td>:</td><td>{{ $record->patient->nama_lengkap }}</td>
        <td>No. Registrasi: {{ $record->registration->no_registrasi }}</td>
    </tr>
    <tr>
        <td>Umur / JK</td><td>:</td><td>{{ $record->patient->umur }} th / {{ $record->patient->jenis_kelamin_text }}</td>
        <td>Poli: {{ $record->registration->poliklinik->nama ?? '-' }}</td>
    </tr>
    <tr>
        <td>Dokter</td><td>:</td><td colspan="2">{{ $record->doctor->user->name }}</td>
    </tr>
</table>

<div class="section">S — SUBJECTIVE</div>
<table>
    <tr><td style="width: 20%; font-weight: bold;">Keluhan Utama</td><td>{{ $record->keluhan_utama }}</td></tr>
    <tr><td style="font-weight: bold;">Riwayat Penyakit</td><td>{{ $record->riwayat_penyakit ?: '-' }}</td></tr>
</table>

<div class="section">O — OBJECTIVE (Tanda Vital)</div>
<table border="1" style="border-collapse: collapse;">
    <tr>
        <th>Tekanan Darah</th>
        <th>Suhu</th>
        <th>Nadi</th>
        <th>BB</th>
        <th>TB</th>
        <th>Pernapasan</th>
        <th>IMT</th>
    </tr>
    <tr>
        <td align="center">{{ $record->tekanan_darah ?: '-' }}</td>
        <td align="center">{{ $record->suhu ? $record->suhu . '°C' : '-' }}</td>
        <td align="center">{{ $record->nadi ? $record->nadi . ' bpm' : '-' }}</td>
        <td align="center">{{ $record->berat_badan ? $record->berat_badan . ' kg' : '-' }}</td>
        <td align="center">{{ $record->tinggi_badan ? $record->tinggi_badan . ' cm' : '-' }}</td>
        <td align="center">{{ $record->pernapasan ? $record->pernapasan . ' x' : '-' }}</td>
        <td align="center">
            @if($record->imt)
                {{ $record->imt }} ({{ $record->imt_kategori }})
            @else
                -
            @endif
        </td>
    </tr>
</table>

<div class="section">A — ASSESSMENT</div>
<table>
    <tr><td style="width: 20%; font-weight: bold;">Diagnosa</td><td>{{ $record->diagnosa }}</td></tr>
    <tr><td style="font-weight: bold;">ICD-10</td><td>{{ $record->icd10_code ?: '-' }}</td></tr>
</table>

<div class="section">P — PLAN</div>
<table>
    <tr><td style="width: 20%; font-weight: bold;">Tindakan</td><td>{{ $record->tindakan ?: '-' }}</td></tr>
    <tr><td style="font-weight: bold;">Catatan</td><td>{{ $record->catatan_dokter ?: '-' }}</td></tr>
</table>

@if($record->prescription && $record->prescription->items->count() > 0)
    <div class="section">RESEP OBAT ({{ $record->prescription->kode_resep }})</div>
    <table border="1" style="border-collapse: collapse;">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Obat</th>
                <th>Jumlah</th>
                <th>Aturan Pakai</th>
            </tr>
        </thead>
        <tbody>
            @foreach($record->prescription->items as $i => $item)
                <tr>
                    <td align="center">{{ $i + 1 }}</td>
                    <td>{{ $item->medicine->nama }}</td>
                    <td align="center">{{ $item->jumlah }}</td>
                    <td>{{ $item->aturan_pakai }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endif

<div class="signature">
    <p>Jakarta, {{ $record->created_at->format('d F Y') }}</p>
    <p style="margin-top: 60px;">{{ $record->doctor->user->name }}</p>
    <p>SIP: {{ $record->doctor->sip_number }}</p>
</div>

</body>
</html>