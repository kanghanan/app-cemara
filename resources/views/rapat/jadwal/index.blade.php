@extends('layouts.app')

@section('content')
<div class="container">
    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb">
        <!-- <ol class="breadcrumb bg-light p-2 rounded"> -->
        <ol class="breadcrumb">
            <li class="breadcrumb-item">Manajemen Rapat</li>
            <li class="breadcrumb-item active" aria-current="page">Jadwal Rapat</li>
        </ol>
    </nav>

    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mt-3">
        <h4 class="fw-bold mb-0">Jadwal Rapat</h4>
        @if(in_array(auth()->user()->role, ['admin', 'sekretaris', 'notulis']))
            <a href="{{ route('rapat.jadwal.create') }}" class="btn btn-success">+ Tambah Jadwal</a>
        @endif
    </div>

    <br>

    <!-- Filter Jadwal -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('rapat.jadwal.index') }}" class="row g-2 align-items-end">
                <div class="col-md-4">
                    <label for="keyword" class="form-label"><b>Pencarian</b></label>
                    <input type="text" name="keyword" id="keyword" class="form-control"
                        placeholder="Masukkan keyword..." value="{{ request('keyword') }}">
                </div>

                @php $role = auth()->user()->role; @endphp

                @if(in_array($role, ['admin', 'pimpinan', 'sekretaris', 'notulis']))
                    <div class="col-md-4">
                        <label for="seksi_id" class="form-label"><b>Seksi</b></label>
                        <select name="seksi_id" id="seksi_id" class="form-select">
                            <option value="">-- Semua Seksi --</option>
                            @foreach($daftarSeksi as $seksi)
                                <option value="{{ $seksi->id }}" {{ request('seksi_id') == $seksi->id ? 'selected' : '' }}>
                                    {{ $seksi->nama }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                @endif

                <div class="col-md-4">
                    <label class="form-label d-block invisible">Aksi</label>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">Filter</button>
                        <a href="{{ route('rapat.jadwal.index') }}" class="btn btn-outline-secondary">Reset</a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Tabel Jadwal -->
    <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle">
            <thead class="table-light">
            <tr>
                <th class="text-center" style="width: 3%;">No.</th>
                <th class="text-center" style="width: 12%;">Jenis Rapat</th>
                <th class="text-center" style="width: 20%;">Judul</th>
                <th class="text-center" style="width: 20%;">Agenda</th>
                <th class="text-center" style="width: 10%;">Seksi</th>
                <th class="text-center" style="width: 15%;">Tanggal</th>
                <th class="text-center" style="width: 10%;">Waktu</th>
                @if(in_array(auth()->user()->role, ['admin', 'sekretaris', 'notulis']))
                    <th class="text-center">Aksi</th>
                @endif
            </tr>
        </thead>

            <tbody>
                @forelse($jadwalRapat as $jadwal)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $jadwal->jenisRapat->nama ?? '-' }}</td>
                    <td>{{ $jadwal->judul_rapat ?? '-' }}</td>
                    <td>{{ $jadwal->agenda }}</td>
                    <td>
                        @if($jadwal->seksi)
                            <span class="badge bg-secondary">{{ $jadwal->seksi->nama }}</span>
                        @else
                            <span class="text-muted">-</span>
                        @endif
                    </td>
                    <td>{{ \Carbon\Carbon::parse($jadwal->tanggal)->format('d/m/Y') }}</td>
                    <td>{{ \Carbon\Carbon::parse($jadwal->waktu)->format('H:i') }}</td>
                    <td class="text-center">
                        @php $role = auth()->user()->role; @endphp

                        @if(in_array($role, ['admin', 'sekretaris', 'notulis']))
                            <a href="{{ route('rapat.jadwal.edit', $jadwal->id) }}" class="btn btn-sm btn-primary" title="Edit">
                                <i class="bi bi-pencil-square"></i>
                            </a>
                            <form action="{{ route('rapat.jadwal.destroy', $jadwal->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus jadwal ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" title="Hapus">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        @else
                            <span class="text-muted">-</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="text-center text-muted">Belum ada jadwal rapat yang ditampilkan.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
