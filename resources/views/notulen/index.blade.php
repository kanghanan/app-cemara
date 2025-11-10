@extends('layouts.app')

@section('content')
<div class="container">
    {{-- Breadcrumb --}}
    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb">
            <li class="breadcrumb-item">Notulen</li>
            <li class="breadcrumb-item active" aria-current="page">
                <a href="{{ route('notulen.index') }}">Daftar Notulen</a>
            </li>
        </ol>
    </nav>

    <h5 class="mb-4 fw-bold">Daftar Notulen</h5>

    {{-- Role & Akses --}}
    @php
        $role = auth()->user()->role;
        $userSeksi = auth()->user()->seksi ?? null;
        $bolehBuat = in_array($role, ['admin', 'sekretaris', 'notulis', 'seksi']);
        $bolehHapus = in_array($role, ['admin', 'sekretaris', 'notulis']);
        $bolehEditSemua = in_array($role, ['admin', 'sekretaris', 'notulis']);
        $tampilkanSeksi = in_array($role, ['admin', 'pimpinan', 'sekretaris', 'notulis', 'seksi']);
    @endphp

    {{-- Tombol Aksi --}}
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            @if ($bolehBuat)
                <a href="{{ route('notulen.create') }}" class="btn btn-success">
                    <i class="bi bi-plus-circle"></i> Buat Notulen Baru
                </a>
            @endif
            <a href="{{ route('notulen.exportListPdf', request()->query()) }}" target="_blank" class="btn btn-danger ms-2">
                <i class="bi bi-file-earmark-pdf"></i> Ekspor Daftar PDF
            </a>
        </div>
    </div>

    {{-- Filter & Pencarian --}}
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" class="row g-3 mb-3">
                <div class="col-md-3">
                    <label class="form-label"><b>Pencarian Umum</b></label>
                    <input type="text" name="q" class="form-control" value="{{ request('q') }}" placeholder="Ketik kata kunci...">
                </div>

                <div class="col-md-2">
                    <label class="form-label" style="font-size: 10pt"><b>Jenis Rapat</b></label>
                    <select name="jenis_rapat" class="form-select">
                        <option value="">Pilih Jenis</option>
                        @foreach ($daftarJenisRapat as $jenis)
                            <option value="{{ $jenis->nama }}" {{ request('jenis_rapat') == $jenis->nama ? 'selected' : '' }}>
                                {{ $jenis->nama }}
                            </option>
                        @endforeach
                    </select>
                </div>

                @if($role !== 'seksi')
                    <div class="col-md-3">
                        <label class="form-label" style="font-size: 10pt"><b>Seksi/Gara</b></label>
                        <select name="seksi" class="form-select">
                            <option value="">Pilih Seksi/Gara</option>
                            @foreach ([
                                'Bimas','Humas','Katolik','Kepegawaian','Penma','Pendis','Perencana',
                                'PHU','Pontren','PTSP','Subbag TU','Umum','Zawa'
                            ] as $seksi)
                                <option value="{{ $seksi }}" {{ request('seksi') == $seksi ? 'selected' : '' }}>{{ $seksi }}</option>
                            @endforeach
                        </select>
                    </div>
                @endif

                <div class="col-md-2 d-flex align-items-end justify-content-end">
                    <button type="submit" class="btn btn-primary me-2">Filter</button>
                    <a href="{{ route('notulen.index') }}" class="btn btn-secondary">Reset</a>
                </div>
            </form>
        </div>
    </div>

    {{-- Tabel Notulen --}}
    <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th class="text-center" style="width: 20px;">No.</th>
                    <th class="text-center" style="width: 85px;">Tanggal</th>
                    <th class="text-center" style="width: 25%;">Judul</th>
                    <th class="text-center" style="width: 25%;">Tema</th>
                    <th class="text-center" style="width: 12%;">Jenis</th>
                    @if($tampilkanSeksi)
                        <th class="text-center" style="width: 8%;">Seksi/Gara</th>
                    @endif
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($notulens as $notulen)
                    @php
                        $notulenSeksi = $notulen->seksi->nama ?? null;
                        $bolehEdit = $bolehEditSemua || ($role === 'seksi' && $userSeksi === $notulenSeksi);
                    @endphp
                    <tr>
                        <td class="text-center">{{ $loop->iteration + ($notulens->currentPage() - 1) * $notulens->perPage() }}.</td>
                        <td>{{ \Carbon\Carbon::parse($notulen->tanggal)->format('d/m/Y') }}</td>
                        <td>{{ $notulen->judul_rapat }}</td>
                        <td>{{ $notulen->tema_rapat }}</td>
                        <td>{{ $notulen->jenisRapat->nama ?? '-' }}</td>
                        @if($tampilkanSeksi)
                            <td class="text-center"><span class="badge bg-primary">{{ $notulen->seksi->nama ?? '-' }}</td>
                        @endif
                        <td class="text-center">
                            <a href="{{ route('notulen.preview-pdf', $notulen->id) }}" target="_blank" class="btn btn-sm btn-secondary" title="Preview">
                                <i class="bi bi-eye"></i>
                            </a>
                            <a href="{{ route('notulen.pdf', $notulen->id) }}" target="_blank" class="btn btn-sm btn-danger" title="Download PDF">
                                <i class="bi bi-file-earmark-pdf"></i>
                            </a>
                            @if ($bolehEdit)
                                <a href="{{ route('notulen.edit', $notulen->id) }}" class="btn btn-sm btn-primary" title="Edit">
                                    <i class="bi bi-pencil-square"></i>
                                </a>
                            @endif
                            @if ($bolehHapus)
                                <form id="form-hapus-{{ $notulen->id }}" action="{{ route('notulen.destroy', $notulen->id) }}" method="POST" style="display:none;">
                                    @csrf
                                    @method('DELETE')
                                </form>
                                <button type="button" class="btn btn-sm btn-danger" onclick="bukaModalHapus({{ $notulen->id }})" title="Hapus">
                                    <i class="bi bi-trash"></i>
                                </button>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="{{ $tampilkanSeksi ? 7 : 6 }}" class="text-center text-muted">Tidak ada notulen ditemukan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        {{-- Pagination --}}
    {{--<div class="d-flex justify-content-between align-items-center mt-n2 flex-wrap">
            <div class="text-muted me-4">
                Menampilkan {{ $notulens->firstItem() }}–{{ $notulens->lastItem() }} dari total {{ $notulens->total() }} notulen
            </div>--}}
            <div class="mt-3 d-flex justify-content-end">
                {{ $notulens->onEachSide(1)->links('pagination::bootstrap-5') }}  
            </div>
        </div>
    </div> 
    
    </table>

    
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
function bukaModalHapus(id) {
    Swal.fire({
        title: 'Yakin ingin menghapus?',
        text: 'Notulen akan dihapus permanen.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Ya, hapus!',
        cancelButtonText: 'Batal',
        reverseButtons: false,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#6c757d'
    }).then((result) => {
        if (result.isConfirmed) {
            document.getElementById(`form-hapus-${id}`).submit();
        }
    });
}
</script>
@endpush