<div class="form-group">
    <label for="service_id">Layanan Utama <span class="text-danger">*</span></label>
    <select name="service_id" id="service_id" class="form-control @error('service_id') is-invalid @enderror" required>
        <option value="">-- Pilih Layanan --</option>
        @foreach ($services as $service)
            <option value="{{ $service->id }}"
                {{ old('service_id', $pet->service_id ?? '') == $service->id ? 'selected' : '' }}>
                {{ $service->nama_layanan }} (Rp {{ number_format($service->tarif_dasar, 0, ',', '.') }})
            </option>
        @endforeach
    </select>
    @error('service_id')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="form-row">
    <div class="form-group col-md-6">
        <label for="pet_code">Kode Hewan <span class="text-danger">*</span></label>
        <input type="text" name="pet_code" id="pet_code"
            class="form-control @error('pet_code') is-invalid @enderror"
            value="{{ old('pet_code', $pet->pet_code ?? '') }}" required>
        @error('pet_code')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
    <div class="form-group col-md-6">
        <label for="nama">Nama Hewan <span class="text-danger">*</span></label>
        <input type="text" name="nama" id="nama"
            class="form-control @error('nama') is-invalid @enderror"
            value="{{ old('nama', $pet->nama ?? '') }}" required>
        @error('nama')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>

<div class="form-row">
    <div class="form-group col-md-6">
        <label for="jenis_hewan">Jenis Hewan <span class="text-danger">*</span></label>
        <input type="text" name="jenis_hewan" id="jenis_hewan"
            class="form-control @error('jenis_hewan') is-invalid @enderror"
            value="{{ old('jenis_hewan', $pet->jenis_hewan ?? '') }}" placeholder="Kucing, Anjing, dll" required>
        @error('jenis_hewan')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
    <div class="form-group col-md-6">
        <label for="umur">Umur <span class="text-danger">*</span></label>
        <input type="text" name="umur" id="umur"
            class="form-control @error('umur') is-invalid @enderror"
            value="{{ old('umur', $pet->umur ?? '') }}" placeholder="2 Tahun / 6 Bulan" required>
        @error('umur')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>

<div class="form-group">
    <label for="status">Status Kesehatan <span class="text-danger">*</span></label>
    <select name="status" id="status" class="form-control @error('status') is-invalid @enderror" required>
        @foreach (['Sehat', 'Rawat Inap', 'Dalam Perawatan', 'Observasi'] as $status)
            <option value="{{ $status }}"
                {{ old('status', $pet->status ?? 'Sehat') === $status ? 'selected' : '' }}>
                {{ $status }}
            </option>
        @endforeach
    </select>
    @error('status')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="form-row">
    <div class="form-group col-md-6">
        <label for="no_hp_pemilik">No. HP Pemilik</label>
        <input type="text" name="no_hp_pemilik" id="no_hp_pemilik"
            class="form-control @error('no_hp_pemilik') is-invalid @enderror"
            value="{{ old('no_hp_pemilik', $pet->no_hp_pemilik ?? '') }}">
        @error('no_hp_pemilik')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
    <div class="form-group col-md-6">
        <label for="alamat_pemilik">Alamat Pemilik</label>
        <input type="text" name="alamat_pemilik" id="alamat_pemilik"
            class="form-control @error('alamat_pemilik') is-invalid @enderror"
            value="{{ old('alamat_pemilik', $pet->alamat_pemilik ?? '') }}">
        @error('alamat_pemilik')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>
