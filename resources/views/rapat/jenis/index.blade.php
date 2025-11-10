@extends('layouts.app')

@section('content')
<div class="container">
    {{-- Breadcrumb --}}
    <nav aria-label="breadcrumb" class="mb-2">
        <ol class="breadcrumb">
            <li class="breadcrumb-item">Manajemen Rapat</a></li>
            <li class="breadcrumb-item active" aria-current="page">Jenis Rapat</a>
            </li>
        </ol>
    </nav>

    {{-- Header & Tombol --}}
    <div class="d-flex justify-content-between align-items-center">
        <h4 class="fw-bold mb-0"><b>Jenis Rapat</b></h4>
        @if(auth()->user()->role === 'admin')
            <a href="{{ route('rapat.jenis.create') }}" class="btn btn-success">+ Tambah Jenis Rapat</a>
        @endif
    </div>
    <br>


    <div class="table-responsive">
        <table id="jenisRapatTable" class="table table-bordered table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th class="text-center" style="width: 1%;">No.</th>
                    <th class="text-center" style="width: 10%;">Nama Jenis</th>
                    <th class="text-center" style="width: 25%;">Deskripsi</th>
                    <th class="text-center" style="width: 8%;">Dibuat Pada</th>
                    @if(auth()->user()->role === 'admin')
                        <th  class="text-center" style="width: 5%;">Aksi</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @forelse($jenisRapat as $index => $jenis)
                    <tr>
                        <td class="text-center">{{ $index + 1 }}.</td>
                        <td>{{ $jenis->nama }}</td>
                        <td>{{ $jenis->deskripsi }}</td>
                        <td class="text-center">{{ \Carbon\Carbon::parse($jenis->created_at)->format('d-m-Y') }}</td>
                        @if(auth()->user()->role === 'admin')
                            <td class="text-center">
                                {{-- Tombol Edit --}}
                                <a href="{{ route('rapat.jenis.edit', $jenis->id) }}" class="btn btn-sm btn-primary" title="Edit">
                                    <i class="bi bi-pencil-square"></i>
                                </a>

                                {{-- Tombol Restore jika soft-deleted --}}
                                @if($jenis->trashed())
                                    <form action="{{ route('rapat.jenis.restore', $jenis->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-warning" title="Pulihkan">
                                            <i class="bi bi-arrow-counterclockwise"></i>
                                        </button>
                                    </form>
                                @else
                                    {{-- Form hapus tersembunyi --}}
                                    <form id="form-hapus-jenis-{{ $jenis->id }}" action="{{ route('rapat.jenis.destroy', $jenis->id) }}" method="POST" style="display:none;">
                                        @csrf
                                        @method('DELETE')
                                    </form>

                                    {{-- Tombol Hapus pakai SweetAlert --}}
                                    <button type="button" class="btn btn-sm btn-danger" onclick="bukaModalHapusJenis({{ $jenis->id }})" title="Hapus">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                @endif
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
        <br>
        <br>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    $(document).ready(function () {
        $('#jenisRapatTable').DataTable({
            order: [[3, 'desc']],
            columnDefs: [
                { orderable: false, targets: [0, {{ auth()->user()->role === 'admin' ? 4 : 'false' }}] }
            ],
            language: {
                url: '//cdn.datatables.net/plug-ins/1.13.6/i18n/id.json'
            }
        });
    });
    function bukaModalHapusJenis(id) {
    Swal.fire({
        title: 'Yakin ingin menghapus?',
        text: 'Jenis rapat akan dihapus permanen.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Ya, hapus!',
        cancelButtonText: 'Batal',
        reverseButtons: false,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#6c757d'
    }).then((result) => {
        if (result.isConfirmed) {
            document.getElementById(`form-hapus-jenis-${id}`).submit();
        }
    });
}

</script>
@endpush

@push('styles')
<link href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css" rel="stylesheet">
@endpush