<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: 'Tahoma', sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ccc; padding: 6px; text-align: left; }
        th { background-color: #f2f2f2; }
        h4 { text-align: center; margin-bottom: 10px; }
    </style>
</head>
<body>
    <h4>Daftar Notulen Rapat</h4>
    <table>
        <thead>
            <tr>
                <th>Tanggal</th>
                <th>Tema</th>
                <th>Jenis</th>
                <th>Pemimpin</th>
                <th>Seksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($notulens as $notulen)
                <tr>
                    <td>{{ \Carbon\Carbon::parse($notulen->tanggal)->format('d/m/Y') }}</td>
                    <td>{{ $notulen->tema_rapat }}</td>
                    <td>{{ $notulen->jenis_rapat }}</td>
                    <td>{{ $notulen->pemimpin_rapat }}</td>
                    <td>{{ $notulen->user->seksi ?? '-' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>