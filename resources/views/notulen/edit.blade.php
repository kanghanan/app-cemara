@extends('layouts.app')

@section('content')
<div class="container">
    {{-- Breadcrumb --}}
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb small">
            <li class="breadcrumb-item"><a href="#">Notulen</a></li>
            <li class="breadcrumb-item"><a href="{{ route('notulen.index') }}">Daftar Notulensi</a></li>
            <li class="breadcrumb-item active" aria-current="page">Edit</li>
        </ol>
    </nav>

    <h4 class="fw-bold mb-4">Edit Notulensi Rapat</h4>

    <form id="form-notulen" action="{{ route('notulen.update', $notulen->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        {{-- Pendahuluan --}}
        <div class="mb-3">
            <label class="form-label"><b>Pendahuluan</b></label>
            <textarea name="deskripsi" class="form-control" rows="3" required>{{ old('deskripsi', $notulen->deskripsi) }}</textarea>
        </div>

        {{-- Tema & Judul Rapat --}}
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label"><b>Judul Rapat</b></label>
                <input type="text" name="judul_rapat" class="form-control" value="{{ old('judul_rapat', $notulen->judul_rapat) }}" required>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label"><b>Tema Rapat</b></label>
                <input type="text" name="tema_rapat" class="form-control" value="{{ old('tema_rapat', $notulen->tema_rapat) }}" required>
            </div>
        </div>

        {{-- Hari & Tanggal --}}
        <div class="row">
            <div class="col-md-3 mb-3">
                <label class="form-label"><b>Hari</b></label>
                <select name="hari" class="form-select" required>
                    @foreach (['Senin','Selasa','Rabu','Kamis','Jumat','Sabtu','Minggu'] as $hari)
                        <option value="{{ $hari }}" {{ old('hari', $notulen->hari) == $hari ? 'selected' : '' }}>{{ $hari }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3 mb-3">
                <label class="form-label"><b>Tanggal</b></label>
                <input type="date" name="tanggal" class="form-control"
                       value="{{ old('tanggal', \Carbon\Carbon::parse($notulen->tanggal)->format('Y-m-d')) }}" required>
                <small class="text-muted">Format tampilan: {{ \Carbon\Carbon::parse($notulen->tanggal)->format('d/m/Y') }}</small>
            </div>
            <div class="col-md-3 mb-3">
                <label class="form-label"><b>Jam Mulai</b></label>
                <input type="time" name="jam_mulai" class="form-control"
                       value="{{ old('jam_mulai', \Carbon\Carbon::parse($notulen->jam_mulai)->format('H:i')) }}" step="60" required>
            </div>
            <div class="col-md-3 mb-3">
                <label class="form-label"><b>Jam Selesai</b></label>
                <input type="time" name="jam_selesai" class="form-control"
                       value="{{ old('jam_selesai', \Carbon\Carbon::parse($notulen->jam_selesai)->format('H:i')) }}" step="60" required>
            </div>
        </div>

        {{-- Pemimpin, Narasumber, Peserta --}}
        <div class="row">
            <div class="col-md-4 mb-3">
                <label class="form-label"><b>Pemimpin Rapat</b></label>
                <input type="text" name="pemimpin_rapat" class="form-control" value="{{ old('pemimpin_rapat', $notulen->pemimpin_rapat) }}" required>
            </div>
            <div class="col-md-4 mb-3">
                <label class="form-label"><b>Narasumber</b></label>
                <textarea name="narasumber" class="form-control" rows="2">{{ old('narasumber', $notulen->narasumber) }}</textarea>
            </div>
            <div class="col-md-4 mb-3">
                <label class="form-label"><b>Peserta Rapat</b></label>
                <textarea name="peserta_rapat" class="form-control" rows="2" required>{{ old('peserta_rapat', $notulen->peserta_rapat) }}</textarea>
            </div>
        </div>

        {{-- Seksi & Notulis --}}
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label"><b>Seksi/Gara</b></label>
                <select name="seksi_id" class="form-select" required>
                    @foreach ($daftarSeksi as $seksi)
                        <option value="{{ $seksi->id }}" {{ old('seksi_id', $notulen->seksi_id) == $seksi->id ? 'selected' : '' }}>
                            {{ $seksi->nama }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label"><b>Nama Notulis</b></label>
                <input type="text" name="nama_notulis" class="form-control" value="{{ old('nama_notulis', $notulen->nama_notulis) }}" required>
            </div>
        </div>

        {{-- Tempat & Jenis Rapat --}}
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label"><b>Tempat Rapat</b></label>
                <input type="text" name="tempat_rapat" class="form-control" value="{{ old('tempat_rapat', $notulen->tempat_rapat) }}" required>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label"><b>Jenis Rapat</b></label>
                <select name="jenis_rapat_id" class="form-select" required>
                    @foreach ($jenisRapatList as $jenis)
                        <option value="{{ $jenis->id }}" {{ old('jenis_rapat_id', $notulen->jenis_rapat_id) == $jenis->id ? 'selected' : '' }}>
                            {{ $jenis->nama }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        {{-- Isi Notulen --}}
        <div class="mb-3">
            <label class="form-label"><b>Isi Notulensi</b></label>
            <textarea name="isi" class="form-control" rows="6" required>{{ old('isi', $notulen->isi) }}</textarea>
        </div>

        {{-- Upload Dokumentasi Baru --}}
        <div class="mb-3">
            <label class="form-label"><b>Upload Dokumentasi Baru (Max. 5 Foto)</b></label>
            <div id="upload-container">
                <div class="mb-2">
                    <input type="file" name="dokumentasi[]" class="form-control" accept="image/*" multiple onchange="previewSingleImage(this)">
                </div>
            </div>
            <button type="button" class="btn btn-sm btn-secondary mt-2" onclick="addUploadField()">Tambah Foto</button>
            <div id="preview-container" class="mt-3 d-flex flex-wrap gap-2" style="position: relative; z-index: 0;"></div>
        </div>

        {{-- Dokumentasi Tersimpan --}}
        @if ($notulen->dokumentasi->count())
            <label class="form-label"><b>Dokumentasi Tersimpan</b></label>
            <div class="d-flex flex-wrap gap-2 mb-5">
                @foreach ($notulen->dokumentasi as $foto)
                    <div class="position-relative">
                        <img src="{{ asset('storage/' . $foto->path) }}" class="img-thumbnail" style="height:100px;">
                        <form action="{{ route('dokumentasi.destroy', $foto->id) }}" method="POST" class="position-absolute top-0 end-0">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger">×</button>
                        </form>
                    </div>
                @endforeach
            </div>
        @endif
    </form>

        {{-- Tombol Aksi di luar form --}}
        <div class="container mt-3">
            <div class="d-flex justify-content-end gap-2">
                <button type="submit" form="form-notulen" class="btn btn-success" title="Simpan perubahan notulen">
                    <i class="bi bi-save"></i> Update
                </button>
                <a href="{{ route('notulen.index') }}" class="btn btn-secondary" title="Kembali ke daftar notulen">Batal</a>
            </div>
        </div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    function previewSingleImage(input) {
        const container = document.getElementById('preview-container');
        if (!container) return;

        const files = input.files;
        const currentPreviews = container.querySelectorAll('.preview-wrapper').length;

        for (let i = 0; i < files.length; i++) {
            if (currentPreviews + i >= 5) {
                alert("Maksimal 5 foto.");
                break;
            }

            const reader = new FileReader();
            reader.onload = e => {
                const wrapper = document.createElement('div');
                wrapper.className = 'preview-wrapper position-relative d-inline-block me-2 mb-2';

                // Buat input file tersembunyi agar ikut dikirim
                const hiddenInput = document.createElement('input');
                hiddenInput.type = 'file';
                hiddenInput.name = 'dokumentasi[]';
                hiddenInput.style.display = 'none';

                // Buat DataTransfer untuk menyimpan file
                const dataTransfer = new DataTransfer();
                dataTransfer.items.add(files[i]);
                hiddenInput.files = dataTransfer.files;

                wrapper.appendChild(hiddenInput);
                wrapper.innerHTML += `
                    <img src="${e.target.result}" class="img-thumbnail" style="height:100px;">
                    <button type="button" class="btn btn-sm btn-danger position-absolute top-0 end-0" onclick="removeUploadField(this)">×</button>
                `;
                container.appendChild(wrapper);
            };
            reader.readAsDataURL(files[i]);
        }

        // Kosongkan input asli agar tidak double
        input.value = '';
    }

    function removeUploadField(button) {
        const wrapper = button.closest('.preview-wrapper');
        if (wrapper) wrapper.remove();
    }

    function addUploadField() {
        const container = document.getElementById('upload-container');
        const previewContainer = document.getElementById('preview-container');
        if (!container || !previewContainer) return;

        const currentFields = previewContainer.querySelectorAll('.preview-wrapper').length;

        if (currentFields >= 5) {
            alert("Maksimal 5 foto.");
            return;
        }

        const div = document.createElement('div');
        div.className = 'mb-2';
        div.innerHTML = `<input type="file" class="form-control" accept="image/*" onchange="previewSingleImage(this)">`;
        container.appendChild(div);
    }

    window.previewSingleImage = previewSingleImage;
    window.removeUploadField = removeUploadField;
    window.addUploadField = addUploadField;

});
</script>
@endpush
@push('style')
<style>
    .preview-wrapper {
        display: inline-block;
        max-width: 120px;
        position: relative;
    }

    #preview-container {
        max-height: 250px;
        overflow-y: auto;
        margin-bottom: 20px;
        position: relative;
        z-index: 0;
    }

    button[type="submit"] {
        position: relative;
        z-index: 9999;
    }

    form {
        padding-bottom: 40px;
    }
</style>
@endpush
