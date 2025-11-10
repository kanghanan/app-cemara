@extends('layouts.app')

@section('content')
<style>
    body {
        background-color: #e5e5e5; font-family: 'Arial', sans-serif;
    }

    .editor-container {
        max-width: 1000px; margin: 30px auto;
        background: #989898; box-shadow: 0 0 10px rgba(0,0,0,0.1);
    }

    .toolbar {
        background: #ffffff; padding: 10px 20px; display: flex;
        flex-wrap: wrap; gap: 10px; border-bottom: 1px solid #ccc;
    }

    .toolbar button,
    .toolbar a {
        padding: 6px 12px; font-size: 11pt; border: 1px solid #ccc; background: #fff; 
        cursor: pointer; text-decoration: none; color: #333; border-radius: 4px;
    }

    .workspace {
        background: #ccc;
    padding: 20px;
    }

    .page {
        background: white; width: 210mm; min-height: 297mm; margin-bottom: 10px;
        margin: 0 auto 10px auto; padding: 10mm 25mm 15mm 25mm; /* atas, kanan, bawah, kiri */
        font-size: 10pt; font-family: 'Arial', sans-serif; line-height: 1.25;
        color: #000; page-break-after: always; border: 1px solid #ccc;
        box-shadow: 0 0 5px rgba(0,0,0,0.1);
    }

    .kop-flex {
        display: flex; align-items: center; justify-content: center;
        gap: 20px; margin-bottom: 10px;
    }

    .kop-text h2 {
        margin: 0; font-size: 14pt; font-weight: bold; text-align: center;
    }

    .kop-text p {
        margin: 0; font-size: 8pt; text-align: center;
    }

    .logo img {
            height: 80px;
        }

    .judul {
        text-align: center; font-weight: bold; margin: 20px 0 10px; font-size: 16px;
        text-decoration: underline;
    }

    .poin {
        font-weight: bold; font-size: 12pt; margin-bottom: 4px;
    }

    .section {
        margin-bottom: 10px;
    }

    .label {
        font-weight: bold; width: 140px; display: inline-block;
    }

    .content {
        display: inline-block;
    }

    .box pre {
        margin: 0; font-family: inherit; font-size: inherit; 
        line-height: 1.25; white-space: pre-wrap;
    }

    .foto-wrapper {
        text-align: center; margin-top: 10px;
    }

    .foto {
        max-width: 50%; height: auto; margin: 8px; border: 1px solid #ccc;
    }

    .ttd {
        margin-top: 40px;
    }

    .ttd table {
        width: 100%; table-layout: fixed;
    }

    .ttd td {
        width: 50%; padding-left: 40px; padding-right: 40px;
        vertical-align: top;text-align: left;
    }                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                     }
</style>

    {{-- <div class="editor-container">
        <div class="toolbar">
            <button onclick="window.print()">🖨️ Cetak</button>
            <a href="{{ route('notulen.download', $notulen->id) }}?nama_file=notulen-rapat.pdf">⬇️ Unduh PDF</a>
            <a href="{{ url()->previous() }}">↩️ Kembali</a>
            <form method="GET" action="{{ route('notulen.download', $notulen->id) }}" style="display: flex; gap: 5px;">
                <input type="text" name="nama_file" value="notulen-rapat.pdf" style="padding: 4px 8px; font-size: 13pt;">
                <button type="submit">💾 Simpan dengan Nama</button>
            </form>
        </div>
    <br>--}}
        <div class="workspace">
    <div class="page">
        <div class="kop-flex">
            <div class="logo">
                <img src="{{ $logoBase64 }}" alt="Logo Kemenag" style="height: 75px;">
            </div>
            <div class="kop-text">
                <h2>KEMENTERIAN AGAMA REPUBLIK INDONESIA</h2>
                <p style="font-size: 10pt">KANTOR KEMENTERIAN AGAMA KABUPATEN REMBANG</p>
                <p style="font-size: 8pt;">
                {{--<p style="font-size: 10pt;">--}}
                    Jalan Pemuda KM. 03 Rembang 59218<br>
                    Telepon: (0295) 691016; Faksimili: (0295) 691016<br>
                    Website: rembang.kemenag.go.id; Email: kabrembang@kemenag.go.id
                </p>
            </div>
        </div>
        <hr style="border: 1px solid #000000; margin-top: 10px;">
        <div class="judul">NOTULENSI RAPAT</div>

        <div class="section">
            {{--<h5>I. Pendahuluan</h5>--}}
            <div class="poin">I. Pendahuluan</div><br>
            <div>{{ $notulen->deskripsi }}</div>
        </div><br>

        <div class="section">
            {{--<h5>II. Jadwal Kegiatan</h5>--}}
            <div class="poin">II. Jadwal Kegiatan</div><br>
            <div><span class="label">Judul</span> <span class="content">: {{ $notulen->judul_rapat ?? '—' }}</span></div>
            <div><span class="label">Tema</span> <span class="content">: {{ $notulen->tema_rapat ?? '—' }}</span></div>
            <div>
                <span class="label">Hari/Tanggal</span> 
                <span class="content">: {{ $notulen->hari }}, {{ \Carbon\Carbon::parse($notulen->tanggal)->translatedFormat('d F Y') }}</span>
            </div>
            <div>
                <span class="label">Jam</span> 
                <span class="content">: {{ $jam_mulai }} - {{ $jam_selesai }} WIB</span>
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
                {{--<h5>III. Narasumber</h5>--}}
                <div class="poin">III. Narasumber</div><br>
                <div>{!! nl2br(e($notulen->narasumber)) !!}</div>
            </div>
        @endif<br>

        <div class="section">
            {{--<h5>IV. Isi Notulensi</h5>--}}
            <div class="poin">IV. Isi Notulensi</div><br>
            <div class="box"><pre>{{ $notulen->isi }}</pre></div>
        </div><br>
    </div>

    <div class="page">
        <div class="section">
            <div class="poin">V. Dokumentasi</div><br>
                @if($notulen->dokumentasi->count())
                <div class="foto-wrapper">
                    @foreach($notulen->dokumentasi as $foto)
                        <img src="{{ asset('storage/' . $foto->path) }}" class="foto">
                    @endforeach
                </div>
                @else
                    <p style="font-style: italic; color: #555;">Belum ada dokumentasi yang diunggah.</p>
                @endif
            </div><br>
        <div class="section ttd">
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
    </div><br>
</div>
    {{--</div>--}}
    @endsection
