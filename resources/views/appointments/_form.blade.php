<div class="form-group">
    <label for="pet_id">Hewan Peliharaan <span class="text-danger">*</span></label>
    <select name="pet_id" id="pet_id" class="form-control @error('pet_id') is-invalid @enderror" required>
        <option value="">-- Pilih Hewan --</option>
        @foreach ($pets as $pet)
            <option value="{{ $pet->id }}"
                {{ old('pet_id', $appointment->pet_id ?? request('pet_id')) == $pet->id ? 'selected' : '' }}>
                {{ $pet->nama }} ({{ $pet->jenis_hewan }}) - {{ $pet->pet_code }}
            </option>
        @endforeach
    </select>
    @error('pet_id')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="form-row">
    <div class="form-group col-md-6">
        <label for="nomor_antrean">Nomor Antrean <span class="text-danger">*</span></label>
        <input type="text" name="nomor_antrean" id="nomor_antrean"
            class="form-control @error('nomor_antrean') is-invalid @enderror"
            value="{{ old('nomor_antrean', $appointment->nomor_antrean ?? '') }}" placeholder="ANT-001" required>
        @error('nomor_antrean')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
    <div class="form-group col-md-6">
        <label for="tanggal_janji">Tanggal Janji <span class="text-danger">*</span></label>
        <input type="date" name="tanggal_janji" id="tanggal_janji"
            class="form-control @error('tanggal_janji') is-invalid @enderror"
            value="{{ old('tanggal_janji', isset($appointment) ? $appointment->tanggal_janji->format('Y-m-d') : date('Y-m-d')) }}" required>
        @error('tanggal_janji')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>

<div class="form-group">
    <label for="keluhan">Keluhan / Alasan Kunjungan</label>
    <textarea name="keluhan" id="keluhan" rows="3"
        class="form-control @error('keluhan') is-invalid @enderror">{{ old('keluhan', $appointment->keluhan ?? '') }}</textarea>
    @error('keluhan')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="form-row">
    <div class="form-group col-md-6">
        <label for="biaya">Biaya (Rp) <span class="text-danger">*</span></label>
        <input type="number" name="biaya" id="biaya" min="0" step="1000"
            class="form-control @error('biaya') is-invalid @enderror"
            value="{{ old('biaya', $appointment->biaya ?? 0) }}" required>
        @error('biaya')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
    <div class="form-group col-md-6">
        <label for="status_pembayaran">Status Pembayaran <span class="text-danger">*</span></label>
        <select name="status_pembayaran" id="status_pembayaran"
            class="form-control @error('status_pembayaran') is-invalid @enderror" required>
            @foreach (['Belum Lunas', 'Lunas'] as $status)
                <option value="{{ $status }}"
                    {{ old('status_pembayaran', $appointment->status_pembayaran ?? 'Belum Lunas') === $status ? 'selected' : '' }}>
                    {{ $status }}
                </option>
            @endforeach
        </select>
        @error('status_pembayaran')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>

<div class="form-group">
    <label for="catatan_medis">Catatan Medis</label>
    <textarea name="catatan_medis" id="catatan_medis" rows="3"
        class="form-control @error('catatan_medis') is-invalid @enderror">{{ old('catatan_medis', $appointment->catatan_medis ?? '') }}</textarea>
    @error('catatan_medis')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>
