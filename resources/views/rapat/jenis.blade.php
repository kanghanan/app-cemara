@extends('layouts.app')

@section('content')
<div class="mb-4 d-flex justify-content-between align-items-center">
    <div>
        <h4 class="fw-bold mb-0">Jenis Rapat</h4>
        <p class="text-muted">Halaman ini menampilkan daftar jenis rapat yang digunakan dalam sistem Cemara.</p>
    </div>
    @if(auth()->user()->role === 'admin')
        <a href="{{ route('rapat.jenis.create') }}" class="btn btn-success">+ Tambah Jenis Rapat</a>
    @endif
</div>

<!-- Tabel Jenis Rapat -->
<div class="table-responsive">
    <table class="table table-bordered table-hover align-middle">
        <thead class="table-light">
            <tr>
                <th>Nama Jenis</th>
                <th>Deskripsi</th>
                <th>Dibuat Oleh</th>
                <th>Dibuat Pada</th>
                @if(auth()->user()->role === 'admin')
                    <th>Aksi</th>
                @endif
            </tr>
        </thead>
        <tbody>
            @forelse($jenisRapat as $jenis)
                <tr>
                    <td>{{ $jenis->nama }}</td>
                    <td>{{ $jenis->deskripsi }}</td>
                    <td>{{ $jenis->dibuat_oleh }}</td>
                    <td>{{ \Carbon\Carbon::parse($jenis->created_at)->format('d-m-Y') }}</td>
                    @if(auth()->user()->role === 'admin')
                        <td>
                            <a href="{{ route('rapat.jenis.edit', $jenis->id) }}" class="btn btn-sm btn-primary">Edit</a>
                            <form action="{{ route('rapat.jenis.destroy', $jenis->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus jenis rapat ini?')">Hapus</button>
                            </form>
                        </td>
                    @endif
                </tr>
            @empty
                <tr>
                    <td colspan="{{ auth()->user()->role === 'admin' ? 5 : 4 }}" class="text-center text-muted">
                        Belum ada jenis rapat yang terdaftar.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection