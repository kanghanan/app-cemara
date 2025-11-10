@extends('layouts.app')

@section('content')
<div class="container">
    {{-- Breadcrumb --}}
    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item active" aria-current="page">Kelola Seksi</li>
        </ol>
    </nav>

    <h4 class="mb-4"><b>Daftar Seksi/Gara</b></h4>

    {{-- Notifikasi sukses --}}
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    {{-- Bar atas: Tambah Seksi & Pencarian --}}
    <div class="row mb-3">
        <div class="col-md-6">
            <a href="{{ route('seksi.create') }}" class="btn btn-sm btn-success">+ Tambah Seksi</a>
        </div>
        <div class="col-md-6">
            <form method="GET" action="{{ route('seksi.index') }}">
                <div class="d-flex justify-content-end align-items-center gap-2 flex-wrap">
                    <input type="text" name="q" class="form-control form-control-sm w-auto" placeholder="Cari nama seksi..." value="{{ request('q') }}">
                    <button type="submit" class="btn btn-sm btn-primary">Cari</button>
                    <a href="{{ route('seksi.index') }}" class="btn btn-sm btn-secondary">Reset</a>
                </div>
            </form>
        </div>
    </div>

    {{-- Tabel Seksi --}}
    <table class="table table-bordered table-striped">
        <thead class="table-light">
            <tr>
                <th class="text-center" style="width: 20px;">No</th>
                <th class="text-center" style="width: 15%;">Nama Seksi/Gara</th>
                <th class="text-center" style="width: 25%;">Deskripsi</th>
                <th class="text-center">Nama Pejabat</th>
                <th class="text-center">NIP Pejabat</th>
                <th class="text-center" style="width: 150px;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($daftarSeksi as $seksi)
                <tr>
                    <td>{{ ($daftarSeksi->currentPage() - 1) * $daftarSeksi->perPage() + $loop->iteration }}</td>
                    <td>{{ $seksi->nama }}</td>
                    <td>{{ $seksi->deskripsi ?? '-' }}</td>
                    <td>{{ $seksi->kasi ?? '-' }}</td>
                    <td>{{ $seksi->nip ?? '-' }}</td>
                    <td>
                        <a href="{{ route('seksi.edit', $seksi->id) }}" class="btn btn-sm btn-warning">Edit</a>
                        <form action="{{ route('seksi.destroy', $seksi->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin hapus seksi ini?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center">Belum ada seksi.</td></tr>
            @endforelse
        </tbody>
    </table>

    {{-- Pagination --}}
    <div class="d-flex justify-content-end">
        {{ $daftarSeksi->onEachSide(1)->appends(['q' => request('q')])->links('pagination::bootstrap-5') }}
    </div>
</div>
@endsection
