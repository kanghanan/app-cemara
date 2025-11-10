<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Notulensi Rapat - {{ $notulen['tema_rapat'] ?? '—' }}</title>
    <style>
        @page {
            margin: 15px auto;
            padding: 10mm 25mm 15mm 25mm;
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
            height: 80px;
        }

        .kop-text h2 {
            margin: 0;
            font-size: 14pt;
            font-weight: bold;
        }

        .kop-text p {
            margin: 0;
            font-size: 11pt;
        }

        .judul {
            text-align: center;
            font-weight: bold;
            margin: 20px 0 10px;
            font-size: 16px;
            text-decoration: underline;
        }

        .section {
            margin-bottom: 16px;
        }

        .label {
            font-weight: bold;
            width: 140px;
            display: inline-block;
        }

        .content {
            display: inline-block;
        }

        table.jadwal-tanpa-garis {
            width: 100%;
            border-collapse: collapse;
        }

        table.jadwal-tanpa-garis td {
            vertical-align: top;
            padding: 4px 8px;
            border: none;
        }

        table.jadwal-tanpa-garis .label {
            width: 160px;
            font-weight: bold;
        }

        .box pre {
            margin: 0;
            font-family: inherit;
            font-size: inherit;
            line-height: 1.25;
            white-space: pre-wrap;
            word-wrap: break-word;
            overflow-wrap: break-word;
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
            padding: 0 40px;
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
                <p style="text-align: center; font-size: 10pt">KANTOR KEMENTERIAN AGAMA KABUPATEN REMBANG</p>
                <p style="font-size: 8pt; text-align: center;">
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
        <h3>I. Pendahuluan</h3>
        <div>{{ $notulen['deskripsi'] ?? '—' }}</div>
    </div>    

    <div class="section">
        <h3>II. Jadwal Kegiatan</h3>
        <table style="width: 100%; border-collapse: collapse; font-size: 11px;">
            <tr>
                <td style="width: 140px; font-weight: bold; vertical-align: top;">Judul</td>
                <td style="width: 10px; vertical-align: top;">:</td>
                <td style="vertical-align: top;">{{ $notulen['judul_rapat'] ?? '—' }}</td>
            </tr>
            <tr>
                <td style="font-weight: bold; vertical-align: top;">Tema</td>
                <td style="vertical-align: top;">:</td>
                <td style="vertical-align: top;">{{ $notulen->tema_rapat ?? '—' }}</td>
            </tr>
            <tr>
                <td style="font-weight: bold; vertical-align: top;">Hari/Tanggal</td>
                <td style="vertical-align: top;">:</td>
                <td style="vertical-align: top;">{{ $notulen['hari'] ?? '—' }}, {{ \Carbon\Carbon::parse($notulen['tanggal'])->translatedFormat('d F Y') }}</td>
            </tr>
            <tr>
                <td style="font-weight: bold; vertical-align: top;">Jam</td>
                <td style="vertical-align: top;">:</td>
                <td style="vertical-align: top;">{{ $jam_mulai }} - {{ $jam_selesai }} WIB</td>
            </tr>
            <tr>
                <td style="font-weight: bold; vertical-align: top;">Jenis Rapat</td>
                <td style="vertical-align: top;">:</td>
                <td style="vertical-align: top;">{{ $notulen->jenisRapat->nama ?? '—' }}</td>
            </tr>
            <tr>
                <td style="font-weight: bold; vertical-align: top;">Tempat</td>
                <td style="vertical-align: top;">:</td>
                <td style="vertical-align: top;">{{ $notulen->tempat_rapat }}</td>
            </tr>
            <tr>
                <td style="font-weight: bold; vertical-align: top;">Pemimpin Rapat</td>
                <td style="vertical-align: top;">:</td>
                <td style="vertical-align: top;">{{ $notulen->pemimpin_rapat }}</td>
            </tr>
            <tr>
                <td style="font-weight: bold; vertical-align: top;">Peserta</td>
                <td style="vertical-align: top;">:</td>
                <td style="vertical-align: top;">{!! nl2br(e($notulen->peserta_rapat)) !!}</td>
            </tr>
        </table>
    </div>

    @if($notulen->narasumber)
    <div class="section">
        <h3>III. Narasumber</h3>
        <div>{!! nl2br(e($notulen->narasumber)) !!}</div>
    </div>
    @endif

    <div class="section">
        <h3>IV. Isi Notulensi</h3>
        <div class="box"><pre>{{ $notulen->isi }}</pre></div>
    </div>

    @if($notulen->dokumentasi->count())
        <div class="section">
            <h3>V. Dokumentasi</h3>
            <table width="100%" style="border-collapse:collapse;">
                @foreach ($notulen->dokumentasi->take(6)->chunk(2) as $baris)
                    <tr>
                        @foreach ($baris as $foto)
                            <td style="width:50%; text-align:center; padding:6px;">
                                <img src="{{ public_path('storage/' . $foto->path) }}" style="height:175px;"><br>
                            </td>
                        @endforeach
                        @if ($baris->count() < 2)
                            <td style="width:50%;"></td>
                        @endif
                    </tr>
                @endforeach
            </table>
        </div>
    @else
        <div class="section">
            <h3>V. Dokumentasi</h3>
            <p style="font-style: italic; color: #555;">Belum ada dokumentasi yang diunggah.</p>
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
