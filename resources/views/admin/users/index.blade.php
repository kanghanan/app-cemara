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
                    <th class="text-center" style="width: 2%">No.</th>
                    <th class="text-center" style="width: 35%">Nama</th>
                    <th class="text-center" style="width: 20%">Username</th>
                    <th class="text-center" style="width: 10%">Role</th>
                    <th class="text-center" style="width: 10%">Seksi</th>
                    <th class="text-center" style="width: 5%">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $user)
                    <tr>
                        <td class="text-center">{{ $loop->iteration + ($users->currentPage() - 1) * $users->perPage() }}.</td>
                        <td>{{ $user->name }}</td>
                        <td>{{ $user->username ?? '-' }}</td>
                        <td class="text-center"><span class="badge bg-primary">{{ ucfirst($user->role) }}</span></td>
                        <td class="{{ $user->seksi ? '' : 'text-center' }}">
                            {{ optional($user->seksi)->nama ?? '-' }}
                        </td>
                        <td>
                            <div class="d-flex gap-1 justify-content-center">
                                {{-- Tombol Edit --}}
                                <a href="{{ route('admin.users.edit', $user->id) }}" class="btn btn-sm btn-secondary" title="Edit">
                                    <i class="bi bi-pencil-square"></i>
                                </a>

                                {{-- Form hapus tersembunyi --}}
                                <form id="form-hapus-admin-user-{{ $user->id }}" action="{{ route('admin.users.destroy', $user->id) }}" method="POST" style="display:none;">
                                    @csrf
                                    @method('DELETE')
                                </form>

                                {{-- Tombol Hapus pakai SweetAlert --}}
                                <button type="button" class="btn btn-sm btn-danger" onclick="bukaModalHapusAdminUser({{ $user->id }})" title="Hapus">
                                    <i class="bi bi-trash"></i>
                                </button>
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
        <div class="mt-3 d-flex justify-content-end">
            {{ $users->withQueryString()->links('pagination::bootstrap-5') }}
        </div>
    </div>

</div>
@endsection
@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
    function bukaModalHapusAdminUser(id) {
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
                document.getElementById(`form-hapus-admin-user-${id}`).submit();
            }
        });
    }
</script>
@endpush