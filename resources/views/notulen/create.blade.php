<form action="{{ route('notulen.store') }}" method="POST" enctype="multipart/form-data">
  @csrf

  {{-- 1. Kop Rapat --}}
  <div class="mb-3">
    <label for="kop" class="form-label">Kop Rapat</label>
    <input type="text" name="kop" class="form-control">
  </div>

  {{-- 2. Pendahuluan --}}
  <div class="mb-3">
    <label for="deskripsi" class="form-label">Pendahuluan</label>
    <textarea name="deskripsi" class="form-control" rows="3" required></textarea>
  </div>

  {{-- 3. Jadwal Kegiatan --}}
  <div class="row">
    <div class="col-md-4 mb-3">
      <label for="hari" class="form-label">Hari</label>
      <input type="text" name="hari" class="form-control" required>
    </div>
    <div class="col-md-4 mb-3">
      <label for="tanggal" class="form-label">Tanggal</label>
      <input type="date" name="tanggal" class="form-control" required>
    </div>
    <div class="col-md-4 mb-3">
      <label for="pemimpin_rapat" class="form-label">Pemimpin Rapat</label>
      <input type="text" name="pemimpin_rapat" class="form-control" required>
    </div>
  </div>

  <div class="mb-3">
    <label for="peserta_rapat" class="form-label">Peserta Rapat</label>
    <textarea name="peserta_rapat" class="form-control" rows="2" required></textarea>
  </div>

  <div class="row">
    <div class="col-md-6 mb-3">
      <label for="tempat_rapat" class="form-label">Tempat Rapat</label>
      <input type="text" name="tempat_rapat" class="form-control" required>
    </div>
    <div class="col-md-6 mb-3">
      <label for="jenis_rapat" class="form-label">Jenis Rapat</label>
      <input type="text" name="jenis_rapat" class="form-control" required>
    </div>
  </div>

  <div class="mb-3">
    <label for="tema_rapat" class="form-label">Tema Rapat</label>
    <input type="text" name="tema_rapat" class="form-control" required>
  </div>

  {{-- 4. Narasumber --}}
  <div class="mb-3">
    <label for="narasumber" class="form-label">Narasumber</label>
    <input type="text" name="narasumber" class="form-control">
  </div>

  {{-- 5. Isi Notulensi --}}
  <div class="mb-3">
    <label for="isi" class="form-label">Isi Notulensi</label>
    <textarea name="isi" class="form-control" rows="6" required></textarea>
  </div>

  {{-- 6. Dokumentasi Foto --}}
  <div class="mb-3">
    <label for="dokumentasi" class="form-label">Upload Dokumentasi (Foto)</label>
    <input type="file" name="dokumentasi[]" class="form-control" multiple accept="image/*">
  </div>

  <button type="submit" class="btn btn-success">Simpan Notulen</button>
</form>