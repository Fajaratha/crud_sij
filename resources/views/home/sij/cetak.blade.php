<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Surat Ijin Jalan</title>
    <style>
        body {
            font-family: DejaVu Sans, Arial, sans-serif;
            font-size: 14px;
        }
        .center {
            text-align: center;
        }
        .pdf-emblem {
            height: 95px;
            width: auto;
            max-width: 100px;
            object-fit: contain;
            display: block;
            margin: 0 auto 10px auto;
        }
        .header {
            font-weight: bold;
            font-size: 16px;
        }
        .line {
            border-bottom: 2px solid black;
            margin-top: 5px;
        }
        table {
            width: 100%;
            margin-top: 20px;
        }
        td {
            padding: 4px;
        }
        .ttd {
            margin-top: 60px;
            text-align: right;
        }
    </style>
</head>
<body>

    @if(! empty($emblemDataUri))
    <div class="center">
        <img src="{{ $emblemDataUri }}" alt="Lambang TNI Angkatan Udara" class="pdf-emblem">
    </div>
    @endif

    <div class="center header">
        KORPS PASUKAN GERAK CEPAT<br>
        DETASEMEN MARKAS
    </div>

    <div class="line"></div>

    <br>

    <div class="center">
        <h3>SURAT IJIN JALAN</h3>
        Nomor {{ $sij->nomor_sij }}
    </div>

    <table>
        <tr>
            <td width="200">Nama</td>
            <td>: {{ $sij->nama }}</td>
        </tr>
        <tr>
            <td>NRP</td>
            <td>: {{ $sij->nrp }}</td>
        </tr>
        <tr>
            <td>Jabatan</td>
            <td>: {{ $sij->jabatan ?? '—' }}</td>
        </tr>
        <tr>
            <td>Tujuan</td>
            <td>: {{ $sij->tujuan }}</td>
        </tr>
        <tr>
            <td>Keperluan</td>
            <td>: {{ $sij->keperluan }}</td>
        </tr>
        <tr>
            <td>Tanggal Berangkat</td>
            <td>: {{ $sij->tanggal_berangkat?->format('d/m/Y') ?? $sij->tanggal_berangkat }}</td>
        </tr>
        <tr>
            <td>Tanggal Kembali</td>
            <td>: {{ $sij->tanggal_kembali?->format('d/m/Y') ?? $sij->tanggal_kembali }}</td>
        </tr>
    </table>

    <div class="ttd">
        Dikeluarkan di Bandung <br>
        {{ date('d F Y') }}<br><br><br>

        {{ config('app.pimpinan.jabatan') }}<br><br><br><br>

        <b>{{ config('app.pimpinan.nama') }}</b><br>
        NRP {{ config('app.pimpinan.nrp') }}
    </div>

</body>
</html>
