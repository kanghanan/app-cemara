@extends('layouts.app')

@section('content')
<div class="mb-4">
    <h4 class="fw-bold">Edit Profil</h4>
    <p class="text-muted">Perbarui informasi akun Anda di sistem <b>Cemara</b>.</p>
</div>

<div class="row g-4">
    <!-- Form Foto Profil -->
    <div class="col-md-4">
        <form id="formFoto" method="POST" action="{{ route('profil.updateFoto') }}" enctype="multipart/form-data">
            @csrf
            <div class="mb-4 position-relative d-inline-block">
                <img id="previewFoto" src="{{ $user->foto_url }}"
                     class="rounded-circle border" width="120" height="120" style="object-fit: cover;">
                {{--<label for="foto" class="position-absolute bottom-0 end-0 bg-light rounded-circle p-2 shadow-sm" style="cursor:pointer;">
                    <i class="bi bi-camera-fill text-dark"></i>
                </label>--}}
                <input type="file" name="photo" id="foto" class="d-none" accept="image/*">
                @error('photo') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
            </div>
        </form>
    </div>

    <!-- Form Data Profil -->
    <div class="col-md-8">
        <form method="POST" action="{{ route('profil.update') }}">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label for="name" class="form-label">Nama</label>
                <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror"
                       value="{{ old('name', $user->name) }}" required>
                @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label for="seksi_id" class="form-label">Seksi/Gara</label>
                <select name="seksi_id" id="seksi_id" class="form-select @error('seksi_id') is-invalid @enderror" required>
                    <option value="">Pilih Seksi/Gara</option>
                    @foreach($daftarSeksi as $seksi)
                        <option value="{{ $seksi->id }}" {{ old('seksi_id', $user->seksi_id) == $seksi->id ? 'selected' : '' }}>
                            <!-- {{ $seksi->nama }}{{ $seksi->deskripsi ? ' - ' . $seksi->deskripsi : '' }} -->
                            {{ $seksi->nama }}
                        </option>
                    @endforeach
                </select>
                @error('seksi_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <button type="submit" class="btn btn-success">Simpan Perubahan</button>
            <a href="{{ route('profil') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>

<!-- Modal Crop -->
<div class="modal fade" id="modalCrop" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-body">
        <div><img id="cropImage" style="max-width: 100%;"></div>
      </div>
      <div class="modal-footer">
        <button type="button" id="btnCrop" class="btn btn-success">Simpan</button>
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
      </div>
    </div>
  </div>
</div>
@endsection

@section('scripts')
<!-- Cropper.js -->
<link href="https://cdn.jsdelivr.net/npm/cropperjs@1.5.13/dist/cropper.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/cropperjs@1.5.13/dist/cropper.min.js"></script>

<script>
let cropper;
const inputFoto = document.getElementById('foto');
const previewFoto = document.getElementById('previewFoto');
const cropImage = document.getElementById('cropImage');
const modalCrop = new bootstrap.Modal(document.getElementById('modalCrop'));
const formFoto = document.getElementById('formFoto');

inputFoto.addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (!file) return;

    const reader = new FileReader();
    reader.onload = function(event) {
        cropImage.onload = function() {
            if (cropper) cropper.destroy();
            cropper = new Cropper(cropImage, {
                aspectRatio: 1,
                viewMode: 1,
                autoCropArea: 1,
            });
        };
        cropImage.src = event.target.result;
        modalCrop.show();
    };
    reader.readAsDataURL(file);
});

document.getElementById('btnCrop').addEventListener('click', function() {
    const canvas = cropper.getCroppedCanvas({ width: 300, height: 300 });
    canvas.toBlob(function(blob) {
        const fileInput = new File([blob], "cropped.jpg", { type: "image/jpeg" });
        const dataTransfer = new DataTransfer();
        dataTransfer.items.add(fileInput);
        inputFoto.files = dataTransfer.files;

        previewFoto.src = canvas.toDataURL();
        modalCrop.hide();

        formFoto.submit();
    });
});
</script>
@endsection
