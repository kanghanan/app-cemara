@extends('layouts.app')

@section('content')
<div class="container">
    {{-- Breadcrumb --}}
    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb">
            <li class="breadcrumb-item">Notulen</a></li>
            <li class="breadcrumb-item active" aria-current="page"><a href="{{ route('notulen.create') }}">Tambah</a></li>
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
            <textarea name="deskripsi" class="form-control" rows="3" required>{{ is_array(old('deskripsi')) ? '' : old('deskripsi') }}</textarea>
        </div>

        <!-- Judul & Tema-->
        <div class="row">
            {{-- Judul --}}
            <div class="col-md-6 mb-3">
                <label for="judul_rapat" class="form-label"><b>Judul Rapat</b></label>
                <input type="text" name="judul_rapat" class="form-control" value="{{ is_array(old('judul_rapat')) ? '' : old('judul_rapat') }}" required>
            </div>
            {{-- Tema --}}
            <div class="col-md-6 mb-3">
                <label for="tema_rapat" class="form-label"><b>Tema Rapat</b></label>
                <input type="text" name="tema_rapat" class="form-control" value="{{ is_array(old('tema_rapat')) ? '' : old('tema_rapat') }}" required>
            </div>
        </div>

        {{-- Jadwal Kegiatan --}}
        <div class="row">
            <div class="col-md-3 mb-3">
                <label for="hari" class="form-label"><b>Hari</b></label>
                <select name="hari" id="hari" class="form-select" required>
                    <option value="" disabled {{ old('hari') ? '' : 'selected' }}>Pilih hari...</option>
                    @foreach (['Senin','Selasa','Rabu','Kamis','Jumat','Sabtu','Minggu'] as $hari)
                        <option value="{{ $hari }}" {{ old('hari') === $hari ? 'selected' : '' }}>
                            {{ $hari }}
                        </option>
                    @endforeach
                </select>
                @error('hari')
                    <div class="text-danger mt-1">{{ $message }}</div>
                @enderror
            </div>
        

            <div class="col-md-3 mb-3">
                <label for="tanggal" class="form-label"><b>Tanggal</b></label>
                <!-- <input type="date" name="tanggal" class="form-control" value="{{ old('tanggal') }}" required> -->
                <input type="date" name="tanggal" class="form-control" value="{{ is_array(old('tanggal')) ? '' : old('tanggal') }}" required>
                <small class="text-muted"> Format tampilan: 25/09/2025 </small>
            </div>
            <div class="col-md-3 mb-3">
                <label for="jam_mulai" class="form-label"><b>Jam Mulai</b></label>
                <input type="time" name="jam_mulai" class="form-control" value="{{ is_array(old('jam_mulai')) ? '' : old('jam_mulai') }}" required>
                <small class="text-muted">Ketikkan format 24 jam, misal: 14:15</small>
            </div>
            <div class="col-md-3 mb-3">
                <label for="jam_selesai" class="form-label"><b>Jam Selesai</b></label>
                <input type="time" name="jam_selesai" class="form-control" value="{{ is_array(old('jam_selesai')) ? '' : old('jam_selesai') }}" required>
                <small class="text-muted">Ketikkan format 24 jam, misal: 14:15</small>
            </div>
        </div>

        {{-- Narasumber --}}
        <div class = 'row'>
            <div class="col-md-6 mb-3">
                <label for="narasumber" class="form-label"><b>Narasumber</b></label>
                <textarea name="narasumber" class="form-control" rows="2">{{ is_array(old('narasumber')) ? '' : old('narasumber') }}</textarea>
            </div>
            <div class="col-md-6 mb-3">
                <label for="pemimpin_rapat" class="form-label"><b>Pemimpin Rapat</b></label>
                <input type="text" name="pemimpin_rapat" class="form-control" value="{{ is_array(old('pemimpin_rapat')) ? '' : old('pemimpin_rapat') }}" required>
            </div>
        </div>
        {{-- Peserta Rapat --}}
        <div>
            <div class="mb-3">
                <label for="peserta_rapat" class="form-label"><b>Peserta Rapat</b></label>
                <textarea name="peserta_rapat" class="form-control" rows="2" required>{{ is_array(old('peserta_rapat')) ? '' : old('peserta_rapat') }}</textarea>
            </div>
        </div>
        {{-- Lokasi & Jenis Rapat --}}
        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="tempat_rapat" class="form-label"><b>Tempat Rapat</b></label>
                <input type="text" name="tempat_rapat" class="form-control" value="{{ is_array(old('tempat_rapat')) ? '' : old('tempat_rapat') }}" required>
            </div>
            <div class="col-md-6 mb-3">
                <label for="jenis_rapat_id" class="form-label"><b>Jenis Rapat</b></label>
           {{-- <input type="text" name="jenis_rapat" class="form-control" value="{{ old('jenis_rapat') }}" required> --}}
                <select name="jenis_rapat_id" class="form-select" required>
                    <option value="" disabled selected>Pilih jenis rapat...</option>
                    @foreach ($jenisRapatList as $jenis)
                        @php $jenisOld = old('jenis_rapat_id'); @endphp
                        <option value="{{ $jenis->id }}" {{ is_array($jenisOld) ? '' : ($jenisOld == $jenis->id ? 'selected' : '') }}>
                            {{ $jenis->nama }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        {{-- Isi Notulensi --}}
        <div class="mb-3">
            <label for="isi" class="form-label"><b>Isi Notulensi</b></label>
            <textarea name="isi" class="form-control @error('isi') is-invalid @enderror" rows="8" required>{{ is_array(old('isi')) ? '' : old('isi') }}</textarea>
            @error('isi')
                <div class="text-danger mt-1">{{ $message }}</div>
            @enderror
        </div>


        {{-- Seksi & Nama Notulis --}}
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label"><b>Seksi/Gara</b></label>
                @php
                    $user = Auth::user();
                    $role = $user->role; // misal: 'admin', 'sekretaris', 'notulis', 'seksi'
                @endphp

                @if(in_array($role, ['admin', 'sekretaris', 'notulis']))
                    <select name="seksi_id" class="form-select" required>
                        <option value="" disabled selected>Pilih Seksi</option>
                        @foreach ($daftarSeksi as $seksi)
                            @php $seksiOld = old('seksi_id'); @endphp
                            <option value="{{ $seksi->id }}" {{ is_array($seksiOld) ? '' : ($seksiOld == $seksi->id ? 'selected' : '') }}>
                                {{ $seksi->nama }}
                            </option>
                        @endforeach
                    </select>
                @else
                    <input type="hidden" name="seksi_id" value="{{ $user->seksi_id }}">
                    <input type="text" class="form-control" value="{{ $user->seksi->nama }}" readonly>
                @endif
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label"><b>Nama Notulis</b></label>
                <input type="text" name="nama_notulis" class="form-control" placeholder="Masukkan nama notulis..." value="{{ is_array(old('nama_notulis')) ? '' : old('nama_notulis') }}" required>
            </div>
        </div>


        {{-- Dokumentasi Foto --}}
        <div class="mb-3">
            <label class="form-label"><b>Upload Dokumentasi (Max. 6 Foto)</b></label>
            <small class="text-muted d-block mb-2">Klik tambah untuk upload hingga 6 foto.</small>

            {{-- Container untuk input file --}}
            <div id="upload-container">
                <div class="mb-2">
                    <input type="file" name="dokumentasi[]" class="form-control mb-1" accept="image/*" onchange="previewSingleImage(this)">
                </div>
            </div>

            {{-- Tombol tambah input --}}
            <button type="button" class="btn btn-sm btn-secondary mt-2" id="tambah-foto-btn" onclick="addUploadField()">Tambah Foto</button>

            {{-- Preview gambar ditaruh di bawah tombol --}}
            <div id="preview-container" class="mt-3 d-flex flex-wrap gap-2" style="min-height: 120px;"></div>
        </div>

        <div class="d-flex justify-content-end mt-3">
            <button type="submit" class="btn btn-success">Simpan</button>
        </div>
    </form>
    <br>
</div>

{{-- Preview Foto + Auto-save Draft --}}
<script>
    // Preview Foto
    function previewSingleImage(input) {
        const previewContainer = document.getElementById('preview-container');
        if (!previewContainer || !input.files.length) return;

        const file = input.files[0];

        // Tampilkan nama file di bawah input
        const fileNameLabel = input.parentElement.querySelector('.file-name');
        if (fileNameLabel) {
            fileNameLabel.textContent = `Dipilih: ${file.name}`;
        }

        const reader = new FileReader();
        reader.onload = e => {
            const wrapper = document.createElement('div');
            wrapper.className = 'preview-wrapper position-relative d-inline-block me-2 mb-2';

            wrapper.innerHTML = `
                <img src="${e.target.result}" class="img-thumbnail" style="height:100px;">
                <button type="button" class="btn btn-sm btn-danger position-absolute top-0 end-0" onclick="removeUploadField(this)">×</button>
                <small class="text-muted d-block text-center mt-1">${file.name}</small>
            `;

            previewContainer.appendChild(wrapper);
            checkUploadLimit();
        };

        reader.readAsDataURL(file);
    }

    function removeUploadField(button) {
        const wrapper = button.closest('.preview-wrapper');
        const container = wrapper.parentElement.parentElement; // div.mb-2

        container.innerHTML = `
            <input type="file" name="dokumentasi[]" class="form-control mb-1" accept="image/*" onchange="previewSingleImage(this)">
            <small class="text-muted file-name d-block mt-1">Belum ada file dipilih</small>
        `;
        checkUploadLimit();
    }


    function addUploadField() {
        const container = document.getElementById('upload-container');
        const previewCount = container.querySelectorAll('.preview-wrapper').length;
        const inputCount = container.querySelectorAll('input[type="file"]:not([style*="display:none"])').length;
        const totalFoto = previewCount + inputCount;

        if (totalFoto >= 6) {
            alert("Maksimal 6 foto.");
            return;
        }

        const div = document.createElement('div');
        div.className = 'mb-2';
        div.innerHTML = `
            <input type="file" name="dokumentasi[]" class="form-control mb-1" accept="image/*" onchange="previewSingleImage(this)">
            <div class="preview-slot"></div>
        `;
        container.appendChild(div);
        checkUploadLimit();
    }

    function checkUploadLimit() {
        const container = document.getElementById('upload-container');

        // Hitung jumlah preview aktif
        const previewCount = container.querySelectorAll('.preview-wrapper').length;

        // Hitung input yang sudah berisi file
        const filledInputs = Array.from(container.querySelectorAll('input[type="file"]'))
            .filter(input => input.files.length > 0).length;

        const totalFoto = previewCount + filledInputs;

        const button = document.getElementById('tambah-foto-btn');
        if (button) {
            button.style.display = totalFoto >= 6 ? 'none' : 'inline-block';
        }
    }

    document.querySelector('form').addEventListener('submit', function(e) {
        const inputs = document.querySelectorAll('input[type="file"]');
        const hasFile = Array.from(inputs).some(input => input.files.length > 0);

        if (!hasFile) {
            alert("Minimal 1 foto dokumentasi harus dipilih.");
            e.preventDefault();
        }
    });

    document.addEventListener('DOMContentLoaded', checkUploadLimit);

    // Auto-save Draft tiap 30 detik
    setInterval(() => {
        const form = document.querySelector('form');
        const formData = new FormData(form);

        // Pastikan Quill tersedia
        if (typeof quill !== 'undefined') {
            formData.append('isi', quill.root.innerHTML);
        }

        fetch("{{ route('notulen.draft') }}", {
            method: "POST",
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: formData
        }).then(res => res.json()).then(data => {
            console.log("Draft disimpan");
        }).catch(err => {
            console.warn("Gagal simpan draft", err);
        });
    }, 30000);
</script>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script>
    flatpickr("#tanggal", {
        dateFormat: "Y-m-d",
        altInput: true,
        altFormat: "d/m/Y",
        locale: "id"
    });

    flatpickr("#jam_mulai", {
        enableTime: true,
        noCalendar: true,
        dateFormat: "H:i",
        time_24hr: true
    });

    flatpickr("#jam_selesai", {
        enableTime: true,
        noCalendar: true,
        dateFormat: "H:i",
        time_24hr: true
    });
</script>
@endpush

{{-- @push('styles')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
@endpush --}}
