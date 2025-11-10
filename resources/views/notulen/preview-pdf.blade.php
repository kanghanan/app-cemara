@extends('layouts.app')

@section('content')
<style>
    body {
        background-color: #e5e5e5;
        font-family: 'Arial', sans-serif;
    }

    .editor-container {
        max-width: 1000px;
        margin: 30px auto;
        background: #fff;
        box-shadow: 0 0 10px rgba(0,0,0,0.1);
    }

    .toolbar {
        background: #f8f8f8;
        padding: 10px 20px;
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        border-bottom: 1px solid #ccc;
    }

    .toolbar button,
    .toolbar a {
        padding: 6px 12px;
        font-size: 11px;
        border: 1px solid #ccc;
        background: #fff;
        cursor: pointer;
        text-decoration: none;
        color: #333;
        border-radius: 4px;
    }

    .workspace {
        padding: 0;
    }

    .page {
        background: white;
        width: 794px;
        min-height: 1123px;
        margin: 30px auto;
        padding: 30px 85px 40px 85px;
        font-size: 11px;
        line-height: 1.25;
        color: #000;
        page-break-after: always;
    }

    .kop-flex {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 20px;
        margin-bottom: 10px;
    }

    .kop-text h2 {
        margin: 0;
        font-size: 14px;
        font-weight: bold;
        text-align: center;
    }

    .kop-text p {
        margin: 0;
        font-size: 11px;
        text-align: center;
    }

    .judul {
        text-align: center;
        font-weight: bold;
        margin: 20px 0 10px;
        font-size: 12px;
        text-decoration: underline;
    }

    .section {
        margin-bottom: 20px;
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

    .foto-wrapper {
        text-align: center;
        margin-top: 10px;
    }

    .foto {
        max-width: 60%;
        height: auto;
        margin: 5px;
        border: 1px solid #ccc;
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

<div class="editor-container">
    <div class="toolbar">
        <button onclick="window.print()">🖨️ Cetak</button>
        <a href="{{ route('notulen.download', $notulen->id) }}?nama_file=notulen-rapat.pdf">⬇️ Unduh PDF</a>
        <a href="{{ url()->previous() }}">↩️ Kembali</a>
        <form method="GET" action="{{ route('notulen.download', $notulen->id) }}" style="display: flex; gap: 5px;">
            <input type="text" name="nama_file" value="notulen-rapat.pdf" style="padding: 4px 8px; font-size: 13px;">
            <button type="submit">💾 Simpan dengan Nama</button>
        </form>
    </div>
<br>
    <div class="workspace">
        <div class="page">
            <div class="kop-flex">
                <div class="logo">
                    <img src="{{ $logoBase64 }}" alt="Logo Kemenag" style="height: 70px;">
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
        </div>

        @if($notulen->narasumber)
        <div class="page">
            <div class="section">
                <h4>III. Narasumber</h4>
                <div>{!! nl2br(e($notulen->narasumber)) !!}</div>
            </div>
        </div>
        @endif

        <div class="page">
            <div class="section">
                <h4>IV. Isi Notulensi</h4>
                <div class="box"><pre>{{ $notulen->isi }}</pre></div>
            </div>
        </div>

        @if($notulen->dokumentasi->count())
        <div class="page">
            <div class="section">
                <h4>V. Dokumentasi</h4>
                <div class="foto-wrapper">
                    @foreach($notulen->dokumentasi as $foto)
                        <img src="{{ asset('storage/' . $foto->path) }}" class="foto">
                    @endforeach
                </div>
            </div>
        </div>
        @endif

        <div class="page">
            <div class="section ttd">
                <h4>VI. Tanda Tangan</h4>
                <table>
                    <tr>
                        <td>
                            Kepala,<br><br><br><br>
                            <u><b>Moh. Mukson</b></u>
                        </td>
                        <td>
                            Rembang, {{ \Carbon\Carbon::parse($notulen->tanggal)->translatedFormat('d F Y') }}<br>
                            Notulis,<br><br><br><br>
                            <u><b>{{ $notulen->nama_notulis ?? '—' }}</b></u>
                        </td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
