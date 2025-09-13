@extends('layouts.app')

@section('content')
<div class="mb-4">
    <h4 class="fw-bold">Statistik Rapat</h4>
    <p class="text-muted">Halaman ini menampilkan statistik jumlah rapat berdasarkan seksi dan jenis rapat.</p>
</div>

<!-- Grafik Statistik -->
<div class="card mb-4">
    <div class="card-body">
        <h5 class="card-title">Grafik Jumlah Rapat per Seksi</h5>
        <canvas id="grafikSeksi" height="120"></canvas>
    </div>
</div>

<!-- Tabel Rekap -->
<div class="card">
    <div class="card-body">
        <h5 class="card-title">Rekap Jumlah Rapat per Jenis</h5>
        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Jenis Rapat</th>
                        <th>Jumlah</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($rekapJenis as $jenis => $jumlah)
                        <tr>
                            <td>{{ $jenis }}</td>
                            <td>{{ $jumlah }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="2" class="text-center text-muted">Belum ada data statistik rapat.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('grafikSeksi').getContext('2d');
    const grafikSeksi = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: {!! json_encode(array_keys($rekapSeksi)) !!},
            datasets: [{
                label: 'Jumlah Rapat',
                data: {!! json_encode(array_values($rekapSeksi)) !!},
                backgroundColor: '#0d6efd',
                borderRadius: 4
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { display: false },
                tooltip: { enabled: true }
            },
            scales: {
                y: { beginAtZero: true }
            }
        }
    });
</script>
@endsection