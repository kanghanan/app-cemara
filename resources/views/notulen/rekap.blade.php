@extends('layouts.app')

@section('content')
<div class="container">
    <h4 class="mb-4">Statistik Notulen Rapat</h4>

    {{-- Form Filter Tahun & Seksi --}}
    <form method="GET" class="row g-3 mb-4">
        <div class="col-md-3">
            <label for="tahun" class="form-label">Tahun</label>
            <select name="tahun" class="form-select">
                @for ($y = now()->year; $y >= 2020; $y--)
                    <option value="{{ $y }}" {{ request('tahun') == $y ? 'selected' : '' }}>{{ $y }}</option>
                @endfor
            </select>
        </div>

        <div class="col-md-3">
            <label for="seksi" class="form-label">Seksi</label>
            <select name="seksi" class="form-select">
                <option value="">-- Semua Seksi --</option>
                <option value="Penma" {{ request('seksi') == 'Penma' ? 'selected' : '' }}>Penma</option>
                <option value="PHU" {{ request('seksi') == 'PHU' ? 'selected' : '' }}>PHU</option>
                <option value="Bimas" {{ request('seksi') == 'Bimas' ? 'selected' : '' }}>Bimas</option>
                <option value="Pendis" {{ request('seksi') == 'Pendis' ? 'selected' : '' }}>Pendis</option>
            </select>
        </div>

        <div class="col-md-6 d-flex align-items-end justify-content-end">
            <button type="submit" class="btn btn-primary me-2">Terapkan Filter</button>
            <a href="{{ route('notulen.rekap') }}" class="btn btn-secondary">Reset</a>
        </div>
    </form>

    {{-- Info Filter Aktif --}}
    @if(request()->filled('tahun') || request()->filled('seksi'))
        <p class="text-muted">
            Menampilkan rekap
            @if(request('seksi')) <strong>Seksi {{ request('seksi') }}</strong> @endif
            @if(request('tahun')) <strong>Tahun {{ request('tahun') }}</strong> @endif
        </p>
    @endif

    {{-- Tombol Ekspor Excel Bulanan --}}
    <form method="GET" action="{{ route('notulen.exportBulananExcel') }}" class="d-flex mb-4">
        <input type="month" name="bulan" class="form-control me-2" value="{{ request('bulan', now()->format('Y-m')) }}">
        <button type="submit" class="btn btn-success">Ekspor Excel Bulanan</button>
    </form>

    <div class="row">
        {{-- Rekap per Seksi --}}
        <div class="col-md-6">
            <h5>Rekap Jumlah Notulen per Seksi</h5>
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Seksi</th>
                        <th>Jumlah Notulen</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($perSeksi as $row)
                        <tr>
                            <td>{{ $row->seksi ?? '-' }}</td>
                            <td>{{ $row->total }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- Rekap per Bulan --}}
        <div class="col-md-6">
            <h5>Rekap Jumlah Notulen per Bulan</h5>
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Bulan</th>
                        <th>Jumlah Notulen</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($perBulan as $row)
                        <tr>
                            <td>{{ \Carbon\Carbon::parse($row->bulan . '-01')->translatedFormat('F Y') }}</td>
                            <td>{{ $row->total }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- Rekap per Tahun --}}
        <div class="col-md-6 mt-4">
            <h5>Rekap Jumlah Notulen per Tahun</h5>
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Tahun</th>
                        <th>Jumlah Notulen</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($perTahun as $row)
                        <tr>
                            <td>{{ $row->tahun }}</td>
                            <td>{{ $row->total }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    {{-- Grafik Jumlah Notulen per Bulan --}}
    <div class="mt-5">
        <h5>Grafik Jumlah Notulen per Bulan</h5>
        <canvas id="chartBulanan" height="120"></canvas>
    </div>
</div>
@endsection

{{-- Chart.js --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('chartBulanan').getContext('2d');
    const chartBulanan = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: {!! json_encode($perBulan->pluck('bulan')->map(fn($b) => \Carbon\Carbon::parse($b . '-01')->translatedFormat('F Y'))) !!},
            datasets: [{
                label: 'Jumlah Notulen',
                data: {!! json_encode($perBulan->pluck('total')) !!},
                backgroundColor: '#0d6efd',
            }]
        },
        options: {
            scales: {
                y: { beginAtZero: true }
            }
        }
    });
</script>