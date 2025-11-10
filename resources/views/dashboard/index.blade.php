@extends('layouts.app')

@section('content')
<div class="mb-4">
    <h4 class="fw-bold">Dashboard</h4>
    <p class="text-muted">Halo {{ $user->name }}, selamat datang di sistem <strong>Cemara</strong>.</p>
</div>

<div class="row">
    <!-- Kartu: Total Notulen -->
    <div class="col-md-4">
        <div class="card border-primary mb-3 shadow-sm">
            <div class="card-body bg-primary text-white">
                <h5 class="card-title">Total Notulen</h5>
                <p class="card-text fs-4">{{ $jumlahNotulen }}</p>
            </div>
        </div>
    </div>

    <!-- Kartu: Rapat Terlaksana -->
    <div class="col-md-4">
        <div class="card border-success mb-3 shadow-sm">
            <div class="card-body bg-success text-white">
                <h5 class="card-title">Rapat Terlaksana</h5>
                <p class="card-text fs-4">{{ $rapatTerlaksana ?? '-' }}</p>
            </div>
        </div>
    </div>

    <!-- Kartu: Rapat Mendatang -->
    <div class="col-md-4">
        <div class="card border-warning mb-3 shadow-sm">
            <div class="card-body bg-warning text-black">
                <h5 class="card-title">Rapat Akan Dilaksanakan</h5>
                <p class="card-text fs-4">{{ $rapatAkanDatang ?? '-' }}</p>
            </div>
        </div>
    </div>

    
</div>

<!-- Statistik Rapat -->
@if(in_array($user->role, ['admin', 'pimpinan', 'sekretaris', 'notulis']))
<div class="mt-5">
    <h5 class="fw-bold">Statistik Rapat</h5>
    <!-- <div class="row">
        <div class="col-md-6">
            <div class="card mb-3">
                <div class="card-body">
                    <h6 class="card-title">Grafik Jumlah Rapat per Seksi</h6>
                    <canvas id="grafikSeksi" height="120"></canvas>
                </div>
            </div>
        </div> -->
        <div class="col-md-6">
            <div class="card mb-3">
                <div class="card-body">
                    <h6 class="card-title">Rekap Jumlah Rapat per Jenis</h6>
                    <table class="table table-sm table-bordered">
                        <thead class="table-light">
                            <tr><th>Jenis</th><th>Jumlah</th></tr>
                        </thead>
                        <tbody>
                            @forelse($rekapJenis as $jenis => $jumlah)
                                <tr><td>{{ $jenis }}</td><td>{{ $jumlah }}</td></tr>
                            @empty
                                <tr><td colspan="2" class="text-muted text-center">Belum ada data</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endif
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
@if(in_array($user->role, ['admin', 'pimpinan', 'sekretaris', 'notulis']))
<script>
    const ctx = document.getElementById('grafikSeksi').getContext('2d');
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: {!! json_encode($rekapSeksi->keys()->toArray()) !!},
            datasets: [{
                label: 'Jumlah Rapat',
                data: {!! json_encode($rekapSeksi->values()->toArray()) !!},
                backgroundColor: '#198754',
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
@endif
@endsection
