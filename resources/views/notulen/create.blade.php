@extends('layouts.app')

@section('content')
<div class="content-wrapper">
    {{-- Breadcrumb --}}
    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb">
            <li class="breadcrumb-item">Notulen</a></li>
            <li class="breadcrumb-item active" aria-current="page"><a href="{{ route('notulen.index') }}">Tambah</a></li>
        </ol>
    </nav>

    {{-- Judul Halaman --}}
    <h4 class="fw-bold mb-4">Form Notulensi Rapat</h4>

    {{-- Form Notulen --}}
    <form action="{{ route('notulen.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        {{-- Feedback Error --}}
        @if ($errors->any())
            <div class="alert alert-danger">
                <strong>Terjadi kesalahan:</strong>
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Pendahuluan --}}
        <div class="mb-3">
            <label for="deskripsi" class="form-label"><b>Pendahuluan</b></label>
            <textarea name="deskripsi" class="form-control" rows="3" required>{{ old('deskripsi') }}</textarea>
        </div>

        {{-- Jadwal Kegiatan --}}
        <div class="row">
            <div class="col-md-3 mb-3">
                <label for="hari" class="form-label"><b>Hari</b></label>
                {{-- <input type="text" name="hari" class="form-control" value="{{ old('hari') }}" required> --}}
                <select name="hari" class="form-select" required>
                    <option value="" disabled selected>Pilih hari...</option>
                    @foreach (['Senin','Selasa','Rabu','Kamis','Jumat','Sabtu','Minggu'] as $hari)
                        <option value="{{ $hari }}" {{ old('hari') == $hari ? 'selected' : '' }}>{{ $hari }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3 mb-3">
                <label for="tanggal" class="form-label"><b>Tanggal</b></label>
                <!-- <input type="date" name="tanggal" class="form-control" value="{{ old('tanggal') }}" required> -->
                <input type="text" name="tanggal" class="form-control" id="tanggal" required>
            </div>
            <div class="col-md-6 mb-3">
                <label for="pemimpin_rapat" class="form-label"><b>Pemimpin Rapat</b></label>
                <input type="text" name="pemimpin_rapat" class="form-control" value="{{ old('pemimpin_rapat') }}" required>
            </div>
        </div>

        {{-- Narasumber --}}
        <div>
            <div class="mb-3">
                <label for="narasumber" class="form-label"><b>Narasumber</b></label>
                <textarea name="narasumber" class="form-control" rows="2">{{ old('narasumber') }}</textarea>
            </div>
        </div>
        {{-- Peserta Rapat --}}
        <div>
            <div class="mb-3">
                <label for="peserta_rapat" class="form-label"><b>Peserta Rapat</b></label>
                <textarea name="peserta_rapat" class="form-control" rows="2" required>{{ old('peserta_rapat') }}</textarea>
            </div>
        </div>
        {{-- Lokasi & Jenis Rapat --}}
        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="tempat_rapat" class="form-label"><b>Tempat Rapat</b></label>
                <input type="text" name="tempat_rapat" class="form-control" value="{{ old('tempat_rapat') }}" required>
            </div>
            <div class="col-md-6 mb-3">
                <label for="jenis_rapat_id" class="form-label"><b>Jenis Rapat</b></label>
           {{-- <input type="text" name="jenis_rapat" class="form-control" value="{{ old('jenis_rapat') }}" required> --}}
                <select name="jenis_rapat_id" class="form-select" required>
                    <option value="" disabled selected>Pilih jenis rapat...</option>
                    @foreach ($jenisRapatList as $jenis)
                        <option value="{{ $jenis->id }}" {{ old('jenis_rapat_id') == $jenis->id ? 'selected' : '' }}>
                            {{ $jenis->nama }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        {{-- Tema Rapat --}}
        <div class="mb-3">
            <label for="tema_rapat" class="form-label"><b>Tema Rapat</b></label>
            <input type="text" name="tema_rapat" class="form-control" value="{{ old('tema_rapat') }}" required>
        </div>

        {{-- Isi Notulensi --}}
        <div class="mb-3">
            <label for="isi" class="form-label"><b>Isi Notulensi</b></label>
            <textarea name="isi" class="form-control" rows="6" required>{{ old('isi') }}</textarea>
        </div>

        {{-- Seksi --}}
        <div class="mb-3">
            <label class="form-label"><b>Seksi</b></label>
            <input type="text" class="form-control" value="{{ auth()->user()->seksi }}" readonly>
        </div>

        {{-- Dokumentasi Foto --}}
        <div class="mb-3">
            <label for="dokumentasi" class="form-label"><b>Upload Dokumentasi (Max. 5 Foto)</b></label>
            <input type="file" name="dokumentasi[]" class="form-control" multiple accept="image/*" onchange="previewImages(event)">
            <div id="preview-container" class="mt-3 d-flex flex-wrap gap-2"></div>
        </div>

        <button type="submit" class="btn btn-success">Simpan Notulen</button>
    </form>
    <br>
</div>

{{-- Preview Foto --}}
<script>
function previewImages(event) {
    const container = document.getElementById('preview-container');
    container.innerHTML = '';
    Array.from(event.target.files).forEach(file => {
        const reader = new FileReader();
        reader.onload = e => {
            const img = document.createElement('img');
            img.src = e.target.result;
            img.className = 'img-thumbnail';
            img.style.height = '100px';
            container.appendChild(img);
        };
        reader.readAsDataURL(file);
    });
}
</script>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script>
    flatpickr("#tanggal", {
        dateFormat: "Y-m-d",       // format yang dikirim ke server
        altInput: true,
        altFormat: "d/m/Y",        // format yang ditampilkan ke user
        locale: "id"
    });
</script>
@endpush

@push('styles')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
@endpush
