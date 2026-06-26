<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: 'Times New Roman', serif; font-size: 12pt; color: #000; margin: 0; }
        .kop { border-bottom: 3px double #000; padding-bottom: 8px; margin-bottom: 16px; text-align: center; }
        .kop h2 { margin: 0; font-size: 16pt; }
        .kop p { margin: 2px 0; font-size: 10pt; }
        .meta { margin-bottom: 16px; }
        .meta td { padding: 1px 4px; vertical-align: top; font-size: 11pt; }
        .isi { text-align: justify; line-height: 1.6; }
        .ttd { margin-top: 48px; width: 40%; float: right; text-align: center; }
        .footer { margin-top: 16px; font-size: 10pt; }
    </style>
</head>
<body>
    @if ($instansi?->kop_surat)
        {!! $instansi->kop_surat !!}
    @else
        <div class="kop">
            <h2>{{ $instansi?->nama ?? config('app.name') }}</h2>
            <p>{{ $instansi?->alamat }}</p>
            <p>Telp: {{ $instansi?->telepon }} {{ $instansi?->email ? ' | Email: '.$instansi->email : '' }}</p>
        </div>
    @endif

    <table class="meta">
        <tr><td style="width:90px;">Nomor</td><td>: {{ $suratKeluar->nomor_surat ?? '............' }}</td></tr>
        <tr><td>Perihal</td><td>: {{ $suratKeluar->perihal }}</td></tr>
        <tr><td>Kepada</td><td>: Yth. {{ $suratKeluar->tujuan }}</td></tr>
    </table>

    <div class="isi">
        {!! $suratKeluar->isi !!}
    </div>

    <div class="ttd">
        <p>{{ $instansi?->format_tanggal ? now()->translatedFormat($instansi->format_tanggal) : now()->format('d F Y') }}</p>
        <br><br><br>
        <p style="font-weight:bold; text-decoration: underline;">{{ $suratKeluar->penandatangan?->name ?? '............' }}</p>
        <p>{{ $suratKeluar->penandatangan?->jabatan }}</p>
    </div>
</body>
</html>
