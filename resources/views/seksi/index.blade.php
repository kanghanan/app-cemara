@extends('layouts.app')

@section('content')
<div class="container">
    {{-- Breadcrumb --}}
    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb">
            <li class="breadcrumb-item">Manajemen Akses</li>
            <li class="breadcrumb-item active" aria-current="page">Kelola Seksi/Gara</li>
        </ol>
    </nav>

    <h4 class="mb-4"><b>Kelola Seksi/Gara</b></h4>

    {{-- Notifikasi sukses --}}
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    {{-- Bar atas: Tambah Seksi & Pencarian --}}
    <div class="row mb-3">
        <div class="col-md-6">
            <a href="{{ route('seksi.create') }}" class="btn btn-sm btn-success">+ Tambah Seksi/Gara</a>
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
                <th class="text-center" style="width: 2%;">No.</th>
                <th class="text-center" style="width: 12%;">Nama Seksi/Gara</th>
                <th class="text-center" style="width: 20%;">Deskripsi</th>
                <th class="text-center" style="width: 25%;">Nama Pejabat</th>
                <th class="text-center" style="width: 15%;">NIP Pejabat</th>
                <th class="text-center" style="width: 8%;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($daftarSeksi as $seksi)
                <tr>
                    <td class="text-center">{{ ($daftarSeksi->currentPage() - 1) * $daftarSeksi->perPage() + $loop->iteration }}.</td>
                    <td>{{ $seksi->nama }}</td>
                    <td class="{{ empty($seksi->deskripsi) ? 'text-center' : ''}}">{{ $seksi->deskripsi ?? '-' }}</td>
                    <td class="{{ empty($seksi->kasi) ? 'text-center' : ''}}">{{ $seksi->kasi ?? '-' }}</td>
                    <td class="{{ empty($seksi->nip) ? 'text-center' : '' }}">{{ $seksi->nip ?? '-' }}</td>
                    <td class="text-center">
                        {{-- Tombol Edit --}}
                        <a href="{{ route('seksi.edit', $seksi->id) }}" class="btn btn-sm btn-warning" title="Edit">
                            <i class="bi bi-pencil-square"></i>
                        </a>

                        {{-- Form hapus tersembunyi --}}
                        <form id="form-hapus-seksi-{{ $seksi->id }}" action="{{ route('seksi.destroy', $seksi->id) }}" method="POST" style="display:none;">
                            @csrf
                            @method('DELETE')
                        </form>

                        {{-- Tombol Hapus pakai SweetAlert --}}
                        <button type="button" class="btn btn-sm btn-danger" onclick="bukaModalHapusSeksi({{ $seksi->id }})" title="Hapus">
                            <i class="bi bi-trash"></i>
                        </button>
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
@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    function bukaModalHapusSeksi(id) {
        Swal.fire({
            title: 'Yakin ingin menghapus?',
            text: 'Seksi akan dihapus permanen.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Ya, hapus!',
            cancelButtonText: 'Batal',
            reverseButtons: false,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#6c757d'
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById(`form-hapus-seksi-${id}`).submit();
            }
        });
    }
</script>
@endpush