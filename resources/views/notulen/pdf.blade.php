<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Notulensi Rapat - {{ $notulen->tema_rapat }}</title>
    <style>
        @page {
            margin: 30px 85px 40px 85px;
        }

        @font-face {
            font-family: 'Arial';
            src: url('{{ public_path('fonts/arial.ttf') }}') format('truetype');
        }

        body {
            font-family: 'Arial', sans-serif;
            font-size: 11px;
            line-height: 1.25;
            margin: 0;
        }

        .kop {
            margin-bottom: 20px;
        }

        .kop-flex {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 20px;
        }

        .logo img {
            height: 70px;
        }

        .kop-text h2 {
            margin: 0;
            font-size: 16px;
            font-weight: bold;
        }

        .kop-text p {
            margin: 0;
            font-size: 11px;
        }

        .judul {
            text-align: center;
            font-weight: bold;
            margin: 20px 0 10px;
            font-size: 14px;
            text-decoration: underline;
        }

        .section {
            margin-bottom: 20px;
            page-break-inside: avoid;
        }

        .label {
            font-weight: bold;
            width: 140px;
            display: inline-block;
        }

        .content {
            display: inline-block;
        }

        .box pre {
            margin: 0;
            font-family: inherit;
            font-size: inherit;
            line-height: 1.25;
            white-space: pre-wrap;
        }

        .dokumentasi {
            page-break-inside: avoid;
            margin-top: 20px;
        }

        .foto-wrapper {
            text-align: center;
            margin-top: 10px;
        }

        .foto {
            max-width: 60%;
            height: auto;
            margin: 5px;
            border: 2px solid #ccc;
        }

        .footer {
            margin-top: 40px;
            font-size: 11px;
            text-align: center;
            color: #888;
        }

        .ttd {
            margin-top: 40px;
        }

        .ttd table {
            width: 100%;
            table-layout: fixed;
        }

        .ttd td {
            width: 50%;
            padding-left: 40px;
            padding-right: 40px;
            vertical-align: top;
            text-align: left;
        }
    </style>
</head>
<body>
    <div class="kop">
        <div class="kop-flex">
            <div class="logo">
                <img src="{{ $logoBase64 }}" alt="Logo Kemenag">
            </div>
            <div class="kop-text">
                <h2 style="text-align: center;">KEMENTERIAN AGAMA REPUBLIK INDONESIA</h2>
                <p style="text-align: center;">KANTOR KEMENTERIAN AGAMA KABUPATEN REMBANG</p>
                <p style="font-size: 10px; text-align: center;">
                    Jalan Pemuda KM. 03 Rembang 59218<br>
                    Telepon: (0295) 691016; Faksimili: (0295) 691016<br>
                    Website: rembang.kemenag.go.id; Email: kabrembang@kemenag.go.id
                </p>
            </div>
        </div>
        <hr style="border: 1px solid #000; margin-top: 10px;">
    </div>

    <div class="judul">NOTULENSI RAPAT</div>

    <div class="section">
        <h4>I. Pendahuluan</h4>
        <div>{{ $notulen->deskripsi }}</div>
    </div>    

    <div class="section">
        <h4>II. Jadwal Kegiatan</h4>
        <div><span class="label">Judul</span> <span class="content">: {{ $notulen->judul_rapat ?? '—' }}</span></div>
        <div><span class="label">Tema</span> <span class="content">: {{ $notulen->tema_rapat ?? '—' }}</span></div>
        <div><span class="label">Hari/Tanggal</span> 
            <span class="content">: {{ $notulen->hari }}, {{ \Carbon\Carbon::parse($notulen->tanggal)->translatedFormat('d F Y') }}</span>
        </div>
        <div><span class="label">Jam</span> 
            <span class="content">: {{ $jam_mulai }} - {{ $jam_selesai }}</span>
        </div>
        <div><span class="label">Jenis Rapat</span> 
            <span class="content">: {{ $notulen->jenisRapat->nama ?? '—' }}</span>
        </div>
        <div><span class="label">Tempat</span> <span class="content">: {{ $notulen->tempat_rapat }}</span></div>
        <div><span class="label">Pemimpin Rapat</span> <span class="content">: {{ $notulen->pemimpin_rapat }}</span></div>
        <div><span class="label">Peserta</span> <span class="content">: {{ $notulen->peserta_rapat }}</span></div>
    </div>

    @if($notulen->narasumber)
    <div class="section">
        <h4>III. Narasumber</h4>
        <div>{!! nl2br(e($notulen->narasumber)) !!}</div>
    </div>
    @endif

    <div class="section">
        <h4>IV. Isi Notulensi</h4>
        <div class="box"><pre>{{ $notulen->isi }}</pre></div>
    </div>

    @if($notulen->dokumentasi->count())
    <div class="section dokumentasi">
        <h4>V. Dokumentasi</h4>
        <div class="foto-wrapper">
            @foreach($notulen->dokumentasi as $foto)
                <img src="{{ asset('storage/' . $foto->path) }}" class="foto">
            @endforeach
        </div>
    </div>
    @endif

    <div class="section ttd">
        <table>
            <tr>
                <td>
                    <br>Kepala,<br><br><br><br><br>
                    <u><b>Moh. Mukson</b></u>
                </td>
                <td>
                    Rembang, {{ \Carbon\Carbon::parse($notulen->tanggal)->translatedFormat('d F Y') }}<br>
                    Notulis,<br><br><br><br><br>
                    <u><b>{{ $notulen->nama_notulis ?? '—' }}</b></u>
                </td>
            </tr>
        </table>
    </div>
</body>
</html>