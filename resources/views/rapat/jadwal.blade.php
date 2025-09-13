@extends('layouts.app')

@section('content')
<div class="mb-4 d-flex justify-content-between align-items-center">
    <div>
        <h4 class="fw-bold mb-0">Jadwal Rapat</h4>
        <p class="text-muted">Daftar rapat yang telah dijadwalkan oleh masing-masing seksi.</p>
    </div>
    @if(in_array(auth()->user()->role, ['admin', 'sekretaris']))
        <a href="{{ route('rapat.jadwal.create') }}" class="btn btn-success">+ Tambah Jadwal</a>
    @endif
</div>

<!-- Filter Jadwal -->
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('rapat.jadwal') }}" class="row g-3">
            <div class="col-md-4">
                <label for="tanggal" class="form-label">Tanggal</label>
                <input type="date" name="tanggal" id="tanggal" class="form-control" value="{{ request('tanggal') }}">
            </div>
            <div class="col-md-4">
                <label for="seksi" class="form-label">Seksi</label>
                <select name="seksi" id="seksi" class="form-select">
                    <option value="">-- Semua Seksi --</option>
                    <option value="Umum" {{ request('seksi') == 'Umum' ? 'selected' : '' }}>Umum</option>
                    <option value="Kepegawaian" {{ request('seksi') == 'Kepegawaian' ? 'selected' : '' }}>Kepegawaian</option>
                    <option value="Pendidikan" {{ request('seksi') == 'Pendidikan' ? 'selected' : '' }}>Pendidikan</option>
                    <!-- Tambahkan seksi lain sesuai kebutuhan -->
                </select>
            </div>
            <div class="col-md-4 d-flex align-items-end">
                <button type="submit" class="btn btn-primary w-100">Filter</button>
            </div>
        </form>
    </div>
</div>

<!-- Tabel Jadwal -->
<div class="table-responsive">
    <table class="table table-bordered table-hover align-middle">
        <thead class="table-light">
            <tr>
                <th>Tanggal</th>
                <th>Waktu</th>
                <th>Tempat</th>
                <th>Jenis Rapat</th>
                <th>Seksi</th>
                <th>Agenda</th>
                <th>Penanggung Jawab</th>
            </tr>
        </thead>
        <tbody>
            @forelse($jadwalRapat as $jadwal)
                <tr>
                    <td>{{ \Carbon\Carbon::parse($jadwal->tanggal)->format('d-m-Y') }}</td>
                    <td>{{ $jadwal->waktu }}</td>
                    <td>{{ $jadwal->tempat }}</td>
                    <td>{{ $jadwal->jenis }}</td>
                    <td>{{ $jadwal->seksi }}</td>
                    <td>{{ $jadwal->agenda }}</td>
                    <td>{{ $jadwal->penanggung_jawab }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center text-muted">Belum ada jadwal rapat yang ditampilkan.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection