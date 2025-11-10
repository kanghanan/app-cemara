<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <style>
        @page {
            size: A4 landscape;
            margin: 30px;
        }
        body {
            font-family: 'Arial', sans-serif;
            font-size: 12px;
            margin: 30px;
        }
        .judul {
            font-size: 16px;
            text-align: center;
            text-decoration: underline;
            margin-bottom: 10px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        th, td {
            border: 1px solid #ccc;
            padding: 6px 8px;
        }
        th {
            background-color: #f2f2f2;
            text-align: center;
        }
        td:nth-child(1), td:nth-child(2), td:nth-child(5), td:nth-child(6) {
            text-align: center;
        }
    </style>
</head>
<body>  
    <h3 class="judul">Daftar Notulen Rapat</h3>

    <table>
        <thead>
            <tr>
                <th style="width: 20px;">No.</th>
                <th style="width: 75px;">Tanggal</th>
                <th style="width: 30%;">Judul</th>
                <th style="width: 25%;">Tema</th>
                <th style="width: 12%;">Jenis</th>
                <th style="width: 20%;">Seksi/Gara</th>
            </tr>
        </thead>
        <tbody>
            @foreach($notulens as $index => $notulen)
                <tr>
                    <td class="text-center">{{ $index + 1 }}.</td>
                    <td>{{ \Carbon\Carbon::parse($notulen->tanggal)->format('d/m/Y') }}</td>
                    <td>{{ $notulen->judul_rapat }}</td>
                    <td>{{ $notulen->tema_rapat}}</td>
                    <td>{{ $notulen->jenisRapat->nama ?? '-' }}</td>
                    <td>{{ $notulen->seksi->nama ?? '-' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <br><br>
    <table style="width: 100%; margin-top: 40px; border: none;">
        <tr>
            <td style="width: 70%; border: none;"></td>
            <td style="border: none; text-align: left;">
                Rembang, {{ \Carbon\Carbon::now()->format('d F Y') }}<br>
                <b>Penanggungjawab</b><br><br><br><br><br>
                <u><b>{{ $penandatangan->kasi ?? '-' }}</b></u><br>
                NIP. {{ $penandatangan->nip ?? '-' }}
            </td>
        </tr>
    </table>
</body>
</html>
