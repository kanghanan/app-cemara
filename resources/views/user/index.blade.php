@extends('layouts.app')

@section('content')
<div class="container">
    {{-- Breadcrumb --}}
    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb">
            <li class="breadcrumb-item">Manajemen Akses</a></li>
            <li class="breadcrumb-item active" aria-current="page"><a href="{{ route('user.index') }}">Daftar Pengguna</a></li>
        </ol>
    </nav>

    <h4 class="mb-4"><b>Daftar Pengguna</b></h4>

   <!-- {{-- Form Pencarian --}}
    <form method="GET" action="{{ route('user.index') }}" class="row g-2 mb-4">
        <div class="col-md-4">
            <input type="text" name="q" class="form-control" placeholder="Cari nama, role, atau seksi..." value="{{ request('q') }}">
        </div>
        <div class="col-md-2">
            <button type="submit" class="btn btn-primary w-100">Cari</button>
        </div>
        <div class="col-md-2">
            <a href="{{ route('user.index') }}" class="btn btn-secondary w-100">Reset</a>
        </div>
    </form> -->

    {{-- Form Pencarian --}}
    <form method="GET" action="{{ route('user.index') }}" class="mb-4">
        <div class="d-flex justify-content-end align-items-center gap-2 flex-wrap">
            <input type="text" name="q" class="form-control form-control-sm w-auto" placeholder="Cari nama, role, atau seksi..." value="{{ request('q') }}">
            <button type="submit" class="btn btn-sm btn-primary">Cari</button>
            <a href="{{ route('user.index') }}" class="btn btn-sm btn-secondary">Reset</a>
        </div>
    </form>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered table-striped">
        <thead class="table-light">
            <tr>
                <th style="width: 5%;">No</th>
                <th>Nama</th>
                <th>Role</th>
                <th>Seksi</th>
                <th style="width: 10%;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($users as $user)
                <tr>
                    <td>{{ ($users->currentPage() - 1) * $users->perPage() + $loop->iteration }}</td>
                    <td>{{ $user->name }}</td>
                    <td>{{ ucfirst($user->role) }}</td>
                    <td>{{ $user->seksi ?? '-' }}</td>
                    <td class="text-center">
                        {{-- Tombol Edit --}}
                        <a href="{{ route('user.edit', $user->id) }}" class="btn btn-sm btn-warning" title="Edit">
                            <i class="bi bi-pencil-square"></i>
                        </a>

                        {{-- Form hapus tersembunyi --}}
                        <form id="form-hapus-user-{{ $user->id }}" action="{{ route('user.destroy', $user->id) }}" method="POST" style="display:none;">
                            @csrf
                            @method('DELETE')
                        </form>

                        {{-- Tombol Hapus pakai SweetAlert --}}
                        <button type="button" class="btn btn-sm btn-danger" onclick="bukaModalHapusUser({{ $user->id }})" title="Hapus">
                            <i class="bi bi-trash"></i>
                        </button>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-center">Belum ada user.</td></tr>
            @endforelse
        </tbody>
    </table>

    <div class="d-flex justify-content-end">
        {{ $users->appends(['q' => request('q')])->links() }}
    </div>
</div>
@endsection
@push
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    function bukaModalHapusUser(id) {
        Swal.fire({
            title: 'Yakin ingin menghapus?',
            text: 'User akan dihapus permanen.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Ya, hapus!',
            cancelButtonText: 'Batal',
            reverseButtons: false,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#6c757d'
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById(`form-hapus-user-${id}`).submit();
            }
        });
    }
</script>
@endpush