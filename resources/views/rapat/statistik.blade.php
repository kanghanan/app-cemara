@extends('layouts.app')

@section('content')
<div class="mb-4">
    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item">Manajemen Rapat</li>
            <li class="breadcrumb-item active" aria-current="page">Statistik Rapat</li>
        </ol>
    </nav>

    <!-- Header -->
    <div class="mt-3">
        <h4 class="fw-bold">Statistik Rapat</h4>
        <!-- <p class="text-muted mb-0">Halaman ini menampilkan statistik jumlah rapat berdasarkan seksi, jenis, waktu, dan status pelaksanaan.</p> -->
    </div>
</div>


<div class="row">
    {{-- Card Jumlah Notulen --}}
    <div class="col-md-4">
        <div class="card text-bg-primary shadow-sm">
            <div class="card-body">
                <h5 class="card-title">Total Notulen</h5>
                <p class="fs-4 fw-bold">{{ $jumlahNotulen ?? 0 }}</p>
            </div>
        </div>
    </div>
    {{-- Card Status Rapat --}}
    <div class="col-md-4">
        <div class="card text-bg-success shadow-sm">
            <div class="card-body">
                <h5 class="card-title">Rapat Terlaksana</h5>
                <p class="fs-4 fw-bold">{{ $rapatTerlaksana ?? 0 }}</p>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-bg-warning shadow-sm">
            <div class="card-body">
                <h5 class="card-title">Rapat Akan Dilaksanakan</h5>
                <p class="fs-4 fw-bold">{{ $rapatAkanDatang ?? 0 }}</p>
            </div>
        </div>
    </div>
</div>
<br><br>
<div class="row">
    {{-- Tabel Rekap Jumlah Rapat per Jenis --}}

    <div class="col-md-6 card",style='center'>
        <div class="card-body">
            <h5 class="card-title" style="text-align: center">Tabel Rekap Jumlah Rapat per Jenis/Gara</h5>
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

    {{-- Tabel Jumlah Rapat per Seksi --}}
    <div class="col-md-6 card",style='center'>
        <div class="card-body">
            <h5 class="card-title text-center">Tabel Jumlah Rapat per Seksi/Gara</h5>
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Seksi</th>
                            <th>Jumlah</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($rekapJumlahPerSeksi as $seksi => $jumlah)
                            <tr>
                                <td>{{ $seksi }}</td>
                                <td>{{ $jumlah }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="2" class="text-center text-muted">Belum ada data rapat per seksi.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

{{-- Grafik Modular --}}
{{-- @php
    $grafikList = [
        ['id' => 'grafikSeksi', 'title' => 'Grafik Jumlah Rapat per Seksi', 'data' => $rekapSeksi ?? [], 'color' => '#198754'],
        ['id' => 'grafikJenis', 'title' => 'Grafik Jumlah Rapat per Jenis', 'data' => $rekapJenis ?? [], 'color' => '#0d6efd'],
        ['id' => 'grafikBulanan', 'title' => 'Grafik Jumlah Rapat per Bulan', 'data' => $rekapBulanan ?? [], 'color' => '#ffc107'],
        ['id' => 'grafikTahunan', 'title' => 'Grafik Jumlah Rapat per Tahun', 'data' => $rekapTahunan ?? [], 'color' => '#6f42c1'],
    ];
@endphp

@foreach ($grafikList as $grafik)
    <div class="card mb-4">
        <div class="card-body">
            <h5 class="card-title">{{ $grafik['title'] }}</h5>
            @if(empty($grafik['data']))
                <p class="text-muted">Belum ada data untuk grafik ini.</p>
            @else
                <canvas id="{{ $grafik['id'] }}" height="120"></canvas>
            @endif
        </div>
    </div>
@endforeach --}}
@endsection

{{--@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const chartConfig = (ctxId, labels, data, label, color = '#0d6efd') => {
            const ctx = document.getElementById(ctxId)?.getContext('2d');
            if (!ctx) return;
            new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: labels,
                    datasets: [{
                        label: label,
                        data: data,
                        backgroundColor: color,
                        borderRadius: 4
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: { display: false },
                        tooltip: { enabled: true },
                        title: {
                            display: true,
                            text: label
                        }
                    },
                    scales: {
                        y: { beginAtZero: true }
                    }
                }
            });
        };

        @foreach ($grafikList as $grafik)
            @if(!empty($grafik['data']))
                chartConfig(
                    '{{ $grafik['id'] }}',
                    @json(array_keys($grafik['data'])),
                    @json(array_values($grafik['data'])),
                    '{{ $grafik['title'] }}',
                    '{{ $grafik['color'] }}'
                );
            @endif
        @endforeach*/
    });
</script>
@endsection --}}
