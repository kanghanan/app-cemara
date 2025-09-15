<div class="mb-3">
    <label for="nama" class="form-label">Nama Jenis Rapat</label>
    <input type="text" name="nama" id="nama" class="form-control" value="{{ old('nama', $jenis->nama ?? '') }}" required>
</div>

<div class="mb-3">
    <label for="deskripsi" class="form-label">Deskripsi</label>
    <textarea name="deskripsi" id="deskripsi" class="form-control" rows="3">{{ old('deskripsi', $jenis->deskripsi ?? '') }}</textarea>
</div>

<button type="submit" class="btn btn-primary">
    {{ isset($jenis) ? 'Update' : 'Simpan' }}
</button>
