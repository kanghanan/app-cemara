@extends('layouts.app')

@section('content')
<div class="container">
    <h4 class="mb-4">Daftar Notulen</h4>

    {{-- Filter & Pencarian --}}
    <form method="GET" class="row g-3 mb-4">
        <div class="col-md-4">
            <label for="q" class="form-label">Pencarian Umum</label>
            <input type="text" name="q" class="form-control" value="{{ request('q') }}" placeholder="Ketik kata kunci...">
        </div>

        <div class="col-md-2">
            <label for="tanggal" class="form-label">Tanggal</label>
            <input type="date" name="tanggal" class="form-control" value="{{ request('tanggal') }}">
        </div>

        <div class="col-md-2">
            <label for="tanggal_awal" class="form-label">Tanggal Awal</label>
            <input type="date" name="tanggal_awal" class="form-control" value="{{ request('tanggal_awal') }}">
        </div>

        <div class="col-md-2">
            <label for="tanggal_akhir" class="form-label">Tanggal Akhir</label>
            <input type="date" name="tanggal_akhir" class="form-control" value="{{ request('tanggal_akhir') }}">
        </div>

        <div class="col-md-2">
            <label for="jenis_rapat" class="form-label">Jenis Rapat</label>
            <input type="text" name="jenis_rapat" class="form-control" value="{{ request('jenis_rapat') }}">
        </div>

        <div class="col-md-3">
            <label for="seksi" class="form-label">Seksi</label>
            <select name="seksi" class="form-select">
                <option value="">-- Semua Seksi --</option>
                <option value="Penma" {{ request('seksi') == 'Penma' ? 'selected' : '' }}>Penma</option>
                <option value="PHU" {{ request('seksi') == 'PHU' ? 'selected' : '' }}>PHU</option>
                <option value="Bimas" {{ request('seksi') == 'Bimas' ? 'selected' : '' }}>Bimas</option>
                <option value="Pendis" {{ request('seksi') == 'Pendis' ? 'selected' : '' }}>Pendis</option>
            </select>
        </div>

        <div class="col-md-3">
            <label for="narasumber" class="form-label">Narasumber</label>
            <input type="text" name="narasumber" class="form-control" value="{{ request('narasumber') }}">
        </div>

        <div class="col-md-12 d-flex justify-content-end">
            <button type="submit" class="btn btn-primary me-2">Filter</button>
            <a href="{{ route('notulen.index') }}" class="btn btn-secondary">Reset</a>
        </div>
    </form>

    {{-- Info hasil pencarian --}}
    @if(request()->anyFilled(['q', 'tanggal', 'tanggal_awal', 'tanggal_akhir', 'tema_rapat', 'jenis_rapat', 'seksi', 'narasumber']))
        <p class="text-muted">Menampilkan hasil pencarian/filter.</p>
    @endif

    {{-- Tombol Ekspor PDF --}}
    <div class="d-flex justify-content-end mb-3">
        <a href="{{ route('notulen.exportListPdf', request()->query()) }}" target="_blank" class="btn btn-outline-danger">
            Ekspor Daftar PDF
        </a>
    </div>

    {{-- Tabel Notulen --}}
    <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>Tanggal</th>
                    <th>Tema Rapat</th>
                    <th>Jenis</th>
                    <th>Pemimpin</th>
                    <th>Seksi</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($notulens as $notulen)
                    <tr>
                        <td>{{ \Carbon\Carbon::parse($notulen->tanggal)->format('d/m/Y') }}</td>
                        <td>{{ $notulen->tema_rapat }}</td>
                        <td>{{ $notulen->jenis_rapat }}</td>
                        <td>{{ $notulen->pemimpin_rapat }}</td>
                        <td>{{ $notulen->user->seksi ?? '-' }}</td>
                        <td>
                            <a href="{{ route('notulen.preview', $notulen->id) }}" target="_blank" class="btn btn-sm btn-outline-secondary">
                                Preview PDF
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted">Tidak ada notulen ditemukan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Pagination --}}
    <div class="d-flex justify-content-center mt-3">
        {{ $notulens->withQueryString()->links() }}
    </div>
</div>
@endsection