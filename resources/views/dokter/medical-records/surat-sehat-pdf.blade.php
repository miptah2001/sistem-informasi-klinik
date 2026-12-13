<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Surat Keterangan Sehat</title>
    <style>
        body { font-family: 'Times New Roman', serif; font-size: 13px; line-height: 1.6; padding: 40px; }
        .kop { text-align: center; border-bottom: 3px double #000; padding-bottom: 15px; margin-bottom: 25px; }
        .kop h1 { margin: 0; font-size: 22px; }
        .kop p { margin: 3px 0; font-size: 12px; }
        h2 { text-align: center; text-decoration: underline; font-size: 16px; margin: 25px 0; }
        .nomor { text-align: center; margin-top: -15px; margin-bottom: 25px; font-size: 12px; }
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

<h2>SURAT KETERANGAN SEHAT</h2>
<div class="nomor">No: SKH/{{ $record->id }}/{{ $record->created_at->format('Y') }}</div>

<p>Yang bertanda tangan di bawah ini, dokter pada {{ config('clinic.name') }}, menerangkan bahwa:</p>

<table class="data">
    <tr><td>Nama</td><td>:</td><td><strong>{{ $record->patient->nama_lengkap }}</strong></td></tr>
    <tr><td>No. RM</td><td>:</td><td>{{ $record->patient->no_rm }}</td></tr>
    <tr><td>Tempat, Tanggal Lahir</td><td>:</td><td>{{ $record->patient->tempat_lahir }}, {{ $record->patient->tanggal_lahir->translatedFormat('d F Y') }}</td></tr>
    <tr><td>Jenis Kelamin</td><td>:</td><td>{{ $record->patient->jenis_kelamin_text }}</td></tr>
    <tr><td>Alamat</td><td>:</td><td>{{ $record->patient->alamat }}</td></tr>
    <tr><td>Pekerjaan</td><td>:</td><td>{{ $record->patient->pekerjaan ?: '-' }}</td></tr>
</table>

<p>Berdasarkan hasil pemeriksaan kesehatan pada tanggal 
<strong>{{ $record->created_at->translatedFormat('d F Y') }}</strong>, 
yang bersangkutan dinyatakan dalam keadaan <strong>SEHAT</strong> 
dan tidak ditemukan kelainan yang berarti.</p>

<p>Surat keterangan ini diberikan untuk keperluan sebagaimana mestinya.</p>

<div class="signature">
    <p>Jakarta, {{ $record->created_at->translatedFormat('d F Y') }}</p>
    <p>Dokter Pemeriksa,</p>
    <p style="margin-top: 70px;"><strong>{{ $record->doctor->user->name }}</strong></p>
    <p>SIP: {{ $record->doctor->sip_number }}</p>
</div>

</body>
</html>