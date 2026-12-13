<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Surat Keterangan Sakit</title>
    <style>
        body { font-family: 'Times New Roman', serif; font-size: 13px; line-height: 1.6; padding: 40px; }
        .kop { text-align: center; border-bottom: 3px double #000; padding-bottom: 15px; margin-bottom: 25px; }
        .kop h1 { margin: 0; font-size: 22px; }
        .kop p { margin: 3px 0; font-size: 12px; }
        h2 { text-align: center; text-decoration: underline; font-size: 16px; margin: 25px 0; }
        .nomor { text-align: center; margin-top: -15px; margin-bottom: 25px; font-size: 12px; }
        p { margin: 5px 0; }
        .data { margin: 15px 0 15px 30px; }
        .data td { padding: 4px 8px; }
        .signature { margin-top: 50px; float: right; text-align: center; width: 250px; }
    </style>
</head>
<body>

<div class="kop">
    <h1>{{ config('clinic.name') }}</h1>
    <p>{{ config('clinic.address') }}</p>
    <p>Telp: {{ config('clinic.phone') }}</p>
</div>

<h2>SURAT KETERANGAN SAKIT</h2>
<div class="nomor">No: SK/{{ $record->id }}/{{ $record->created_at->format('Y') }}</div>

<p>Yang bertanda tangan di bawah ini, dokter pada {{ config('clinic.name') }}, menerangkan bahwa:</p>

<table class="data">
    <tr><td>Nama</td><td>:</td><td><strong>{{ $record->patient->nama_lengkap }}</strong></td></tr>
    <tr><td>No. RM</td><td>:</td><td>{{ $record->patient->no_rm }}</td></tr>
    <tr><td>Umur</td><td>:</td><td>{{ $record->patient->umur }} tahun</td></tr>
    <tr><td>Jenis Kelamin</td><td>:</td><td>{{ $record->patient->jenis_kelamin_text }}</td></tr>
    <tr><td>Alamat</td><td>:</td><td>{{ $record->patient->alamat }}</td></tr>
</table>

<p>Berdasarkan pemeriksaan pada tanggal <strong>{{ $record->created_at->translatedFormat('d F Y') }}</strong>, 
pasien tersebut di atas dalam keadaan sakit dan memerlukan istirahat selama <strong>3 (tiga) hari</strong>, 
terhitung mulai tanggal <strong>{{ $record->created_at->translatedFormat('d F Y') }}</strong> 
sampai dengan <strong>{{ $record->created_at->addDays(3)->translatedFormat('d F Y') }}</strong>.</p>

<p>Diagnosa: <strong>{{ $record->diagnosa }}</strong></p>

<p>Demikian surat keterangan ini dibuat untuk dapat dipergunakan sebagaimana mestinya.</p>

<div class="signature">
    <p>Jakarta, {{ $record->created_at->translatedFormat('d F Y') }}</p>
    <p>Dokter Pemeriksa,</p>
    <p style="margin-top: 70px;"><strong>{{ $record->doctor->user->name }}</strong></p>
    <p>SIP: {{ $record->doctor->sip_number }}</p>
</div>

</body>
</html>