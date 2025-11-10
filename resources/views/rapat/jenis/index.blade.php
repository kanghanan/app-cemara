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
                    <th>No</th>
                    <th>Nama Jenis</th>
                    <th>Deskripsi</th>
                    <th>Dibuat Pada</th>
                    @if(auth()->user()->role === 'admin')
                        <th>Aksi</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @forelse($jenisRapat as $index => $jenis)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $jenis->nama }}</td>
                        <td>{{ $jenis->deskripsi }}</td>
                        <td>{{ \Carbon\Carbon::parse($jenis->created_at)->format('d-m-Y') }}</td>
                        @if(auth()->user()->role === 'admin')
                            <td>
                                <a href="{{ route('rapat.jenis.edit', $jenis->id) }}" class="btn btn-sm btn-primary">Edit</a>
                                @if($jenis->trashed())
                                    <form action="{{ route('rapat.jenis.restore', $jenis->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-warning">Restore</button>
                                    </form>
                                @else
                                    <form action="{{ route('rapat.jenis.destroy', $jenis->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus jenis rapat ini?')">Hapus</button>
                                    </form>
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
</script>
@endpush

@push('styles')
<link href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css" rel="stylesheet">
@endpush