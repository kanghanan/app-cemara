@extends('layouts.app')

@section('content')
<div class="container">
    {{-- Breadcrumb --}}
    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><span>Manajemen Akses</span></li>
            <li class="breadcrumb-item active" aria-current="page">Daftar Pengguna</li>
        </ol>
    </nav>

    <h4 class="mb-4 fw-bold">Daftar Pengguna</h4>
    
    {{-- Notifikasi --}}
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    {{-- Baris Aksi dan Filter --}}
    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
        <a href="{{ route('admin.users.create') }}" class="btn btn-success">+ Tambah Pengguna</a>

        <form method="GET" action="{{ route('admin.users.index') }}" class="d-flex align-items-center gap-2 flex-wrap">
            <input type="text" name="q" class="form-control w-auto" placeholder="Cari nama, role, atau seksi" value="{{ request('q') }}">
            <button type="submit" class="btn btn-primary">Cari</button>
            <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">Reset</a>
        </form>
    </div>

    {{-- Info Jumlah Data --}}
    @if($users->total() > 0)
        <div class="mb-2 text-muted small">
            Menampilkan {{ $users->firstItem() }} sampai {{ $users->lastItem() }} dari total {{ $users->total() }} pengguna
        </div>
    @endif

    {{-- Tabel User --}}
    <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th style="width: 5%">No</th>
                    <th>Nama</th>
                    <th>Username</th>
                    <th>Role</th>
                    <th>Seksi</th>
                    <th style="width: 20%">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $user)
                    <tr>
                        <td>{{ $loop->iteration + ($users->currentPage() - 1) * $users->perPage() }}</td>
                        <td>{{ $user->name }}</td>
                        <td>{{ $user->username ?? '-' }}</td>
                        <td><span class="badge bg-primary">{{ ucfirst($user->role) }}</span></td>
                        <td>{{ optional($user->seksi)->nama ?? '-' }}</td>
                        <td>
                            <div class="d-flex gap-1">
                                <a href="{{ route('admin.users.edit', $user->id) }}" class="btn btn-sm btn-outline-secondary">Edit</a>
                                <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus user ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted">
                            @if(request('q'))
                                Tidak ditemukan hasil untuk pencarian <strong>"{{ request('q') }}"</strong>.
                            @else
                                Belum ada data pengguna.
                            @endif
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Pagination --}}
    @if($users->hasPages())
        <div class="mt-3">
            {{ $users->withQueryString()->links() }}
        </div>
    @endif
</div>
@endsection
