<div class="form-group">
    <label for="kode_layanan">Kode Layanan <span class="text-danger">*</span></label>
    <input type="text" name="kode_layanan" id="kode_layanan"
        class="form-control @error('kode_layanan') is-invalid @enderror"
        value="{{ old('kode_layanan', $service->kode_layanan ?? '') }}" required>
    @error('kode_layanan')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="form-group">
    <label for="nama_layanan">Nama Layanan <span class="text-danger">*</span></label>
    <input type="text" name="nama_layanan" id="nama_layanan"
        class="form-control @error('nama_layanan') is-invalid @enderror"
        value="{{ old('nama_layanan', $service->nama_layanan ?? '') }}" required>
    @error('nama_layanan')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="form-group">
    <label for="tarif_dasar">Tarif Dasar (Rp) <span class="text-danger">*</span></label>
    <input type="number" name="tarif_dasar" id="tarif_dasar" min="0" step="1000"
        class="form-control @error('tarif_dasar') is-invalid @enderror"
        value="{{ old('tarif_dasar', $service->tarif_dasar ?? 0) }}" required>
    @error('tarif_dasar')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="form-group">
    <label for="deskripsi">Deskripsi</label>
    <textarea name="deskripsi" id="deskripsi" rows="3"
        class="form-control @error('deskripsi') is-invalid @enderror">{{ old('deskripsi', $service->deskripsi ?? '') }}</textarea>
    @error('deskripsi')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="form-group">
    <label for="status">Status <span class="text-danger">*</span></label>
    <select name="status" id="status" class="form-control @error('status') is-invalid @enderror" required>
        @foreach (['aktif', 'nonaktif'] as $status)
            <option value="{{ $status }}"
                {{ old('status', $service->status ?? 'aktif') === $status ? 'selected' : '' }}>
                {{ ucfirst($status) }}
            </option>
        @endforeach
    </select>
    @error('status')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>
