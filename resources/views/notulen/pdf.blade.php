<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Notulensi Rapat - {{ $notulen->tema_rapat }}</title>
    <style>
        @font-face {
            font-family: 'Tahoma';
            src: url('{{ storage_path('fonts/tahoma.ttf') }}') format('truetype');
        }

        body {
            font-family: 'Tahoma', sans-serif;
            font-size: 12px;
            line-height: 1.6;
            margin: 40px;
        }

        .kop {
            text-align: center;
            margin-bottom: 20px;
        }

        .kop img {
            height: 60px;
            margin-bottom: 5px;
        }

        .kop h2 {
            margin: 0;
            font-size: 16px;
            font-weight: bold;
        }

        .kop p {
            margin: 0;
            font-size: 12px;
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

        .box {
            border: 1px solid #ccc;
            padding: 10px;
            margin-top: 5px;
            white-space: pre-wrap;
        }

        .foto {
            width: 120px;
            margin: 5px;
            border: 1px solid #ccc;
        }

        .footer {
            margin-top: 40px;
            font-size: 11px;
            text-align: center;
            color: #888;
        }
    </style>
</head>
<body>
    <div class="kop">
        <div class="kop-flex">
            <div class="logo">
                <img src="{{ asset('images/logo-kemenag.png') }}" alt="Logo Kemenag">
            </div>
            <div class="kop-text">
                <h2>KEMENTERIAN AGAMA REPUBLIK INDONESIA</h2>
                <p>KANTOR KEMENTERIAN AGAMA KABUPATEN REMBANG</p>
                <p style="font-size: 10px;">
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
        <div><span class="label">Judul:</span> <span class="content">{{ $notulen->tema_rapat }}</span></div>
        <div><span class="label">Hari/Tanggal:</span> <span class="content">{{ $notulen->hari }}, {{ \Carbon\Carbon::parse($notulen->tanggal)->translatedFormat('d F Y') }}</span></div>
        <div><span class="label">Jenis Rapat:</span> <span class="content">{{ $notulen->jenis_rapat_id }}</span></div>
        <div><span class="label">Tempat:</span> <span class="content">{{ $notulen->tempat_rapat }}</span></div>
        <div><span class="label">Pemimpin Rapat:</span> <span class="content">{{ $notulen->pemimpin_rapat }}</span></div>
        <div><span class="label">Peserta:</span> <span class="content">{{ $notulen->peserta_rapat }}</span></div>
        @if($notulen->narasumber)
            <div><span class="label">Narasumber:</span> <span class="content">{{ $notulen->narasumber }}</span></div>
        @endif
    </div>

    <div class="section">
        <h3>Pendahuluan</h3>
        <div class="box">{{ $notulen->deskripsi }}</div>
    </div>

    <div class="section">
        <h3>Isi Notulensi</h3>
        <div class="box">{!! nl2br(e($notulen->isi)) !!}</div>
    </div>

    @if($notulen->dokumentasi->count())
    <div class="section">
        <h3>Dokumentasi</h3>
        @foreach($notulen->dokumentasi as $foto)
            <img src="{{ storage_path('app/public/' . $foto->path) }}" class="foto">
        @endforeach
    </div>
    @endif

    <div class="section" style="text-align: right;">
        <p>Notulis: {{ $notulen->user->name ?? '—' }}</p>
        <p>Rembang, {{ \Carbon\Carbon::parse($notulen->tanggal)->translatedFormat('d F Y') }}</p>
    </div>

    <div class="footer">
        &copy; {{ date('Y') }} Kementerian Agama Kabupaten Rembang
    </div>
</body>
</html>