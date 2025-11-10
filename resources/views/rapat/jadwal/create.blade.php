@extends('layouts.app')

@section('content')
<div class="container">
    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb">
            <li class="breadcrumb-item">Manajemen Rapat</li>
            <li class="breadcrumb-item">Jadwal Rapat</a></li>
            <li class="breadcrumb-item active" aria-current="page">Edit Jadwal</li>
        </ol>
    </nav>

    <div class="mb-4">
        <h4 class="fw-bold">Edit Jadwal Rapat</h4>
    </div>

    <form action="{{ route('rapat.jadwal.update', $jadwal->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="row">
            {{-- Judul Rapat --}}
            <div class="col-md-6 mb-3">
                <label for="judul_rapat" class="form-label"><strong>Judul Rapat</strong> <span class="text-danger">*</span></label>
                <input type="text" name="judul_rapat" id="judul_rapat"
                    class="form-control @error('judul_rapat') is-invalid @enderror"
                    @php
                        $judulRapat = old('judul_rapat');
                    @endphp
                    <input type="text" name="judul_rapat" class="form-control" value="{{ is_array($judulRapat) ? '' : $judulRapat }}" required>
                @error('judul_rapat')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- Agenda Rapat --}}
            <div class="col-md-6 mb-3">
                <label for="agenda" class="form-label"><strong>Agenda Rapat</strong> <span class="text-danger">*</span></label>
                <input type="text" name="agenda" id="agenda"
                    class="form-control @error('agenda') is-invalid @enderror"
                    value="{{ old('agenda', $jadwal->agenda) }}" required>
                @error('agenda')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- Tanggal --}}
            <div class="col-md-6 mb-3">
                <label for="tanggal" class="form-label"><strong>Tanggal</strong> <span class="text-danger">*</span></label>
                <input type="text" name="tanggal" id="tanggal"
                    class="form-control @error('tanggal') is-invalid @enderror"
                    value="{{ old('tanggal', $jadwal->tanggal) }}" required>
                @error('tanggal')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- Waktu --}}
            <div class="col-md-6 mb-3">
                <label for="waktu" class="form-label"><strong>Jam Rapat</strong> <span class="text-danger">*</span></label>
                <input type="text" name="waktu" id="waktu"
                    class="form-control @error('waktu') is-invalid @enderror"
                    value="{{ old('waktu', $jadwal->waktu) }}" required>
                @error('waktu')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- Tempat --}}
            <div class="col-md-6 mb-3">
                <label for="tempat" class="form-label"><strong>Tempat</strong> <span class="text-danger">*</span></label>
                <input type="text" name="tempat" id="tempat"
                    class="form-control @error('tempat') is-invalid @enderror"
                    value="{{ old('tempat', $jadwal->tempat) }}" required>
                @error('tempat')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- Jenis Rapat --}}
            <div class="col-md-6 mb-3">
                <label for="jenis_rapat_id" class="form-label"><strong>Jenis Rapat</strong> <span class="text-danger">*</span></label>
                <select name="jenis_rapat_id" id="jenis_rapat_id"
                        class="form-select @error('jenis_rapat_id') is-invalid @enderror" required>
                    <option value="">-- Pilih Jenis Rapat --</option>
                    @foreach ($daftarJenis as $jenis)
                        <option value="{{ $jenis->id }}" {{ old('jenis_rapat_id', $jadwal->jenis_rapat_id) == $jenis->id ? 'selected' : '' }}>
                            {{ $jenis->nama }}
                        </option>
                    @endforeach
                </select>
                @error('jenis_rapat_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- Seksi/Gara --}}
            <div class="col-md-6 mb-3">
                <label for="seksi_id" class="form-label"><strong>Seksi/Gara</strong> <span class="text-danger">*</span></label>
                <select name="seksi_id" id="seksi_id"
                        class="form-select @error('seksi_id') is-invalid @enderror" required>
                    <option value="">-- Pilih Seksi --</option>
                    @foreach ($daftarSeksi as $seksi)
                        <option value="{{ $seksi->id }}" {{ old('seksi_id', $jadwal->seksi_id) == $seksi->id ? 'selected' : '' }}>
                            {{ $seksi->nama }}
                        </option>
                    @endforeach
                </select>
                @error('seksi_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- Penanggung Jawab --}}
            <div class="col-md-6 mb-3">
                <label for="penanggung_jawab" class="form-label"><strong>Penanggung Jawab</strong> <span class="text-danger">*</span></label>
                <input type="text" name="penanggung_jawab" id="penanggung_jawab"
                    class="form-control @error('penanggung_jawab') is-invalid @enderror"
                    value="{{ old('penanggung_jawab', $jadwal->penanggung_jawab) }}" required>
                @error('penanggung_jawab')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>

        {{-- Tombol --}}
        <button type="submit" class="btn btn-primary">Perbarui Jadwal</button>
        <a href="{{ route('rapat.jadwal.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</div>
@endsection

@push('styles')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script>
    flatpickr("#tanggal", {
        dateFormat: "Y-m-d",
        altInput: true,
        altFormat: "d/m/Y",
        locale: "id"
    });

    flatpickr("#waktu", {
        enableTime: true,
        noCalendar: true,
        dateFormat: "H:i",
        time_24hr: true
    });
</script>
@endpush
