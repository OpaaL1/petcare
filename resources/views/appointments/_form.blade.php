@csrf
<div class="mb-3">
    <label class="form-label">Hewan</label>
    <select name="pet_id" class="form-select @error('pet_id') is-invalid @enderror">
        <option value="">-- Pilih hewan --</option>
        @foreach ($pets as $pet)
            <option value="{{ $pet->id }}" @selected(old('pet_id', $appointment->pet_id ?? '') == $pet->id)>
                {{ $pet->name }}
            </option>
        @endforeach
    </select>
    @error('pet_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>
<div class="mb-3">
    <label class="form-label">Layanan</label>
    <select name="service_id" class="form-select @error('service_id') is-invalid @enderror">
        <option value="">-- Pilih layanan --</option>
        @foreach ($services as $service)
            <option value="{{ $service->id }}" @selected(old('service_id', $appointment->service_id ?? '') == $service->id)>
                {{ $service->name }}
            </option>
        @endforeach
    </select>
    @error('service_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>
<div class="mb-3">
    <label class="form-label">Tanggal & Jam</label>
    <input type="datetime-local" name="appointment_date" class="form-control @error('appointment_date') is-invalid @enderror"
        value="{{ old('appointment_date', isset($appointment) ? $appointment->appointment_date->format('Y-m-d\TH:i') : '') }}">
    @error('appointment_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>
<div class="mb-3">
    <label class="form-label">Status</label>
    <select name="status" class="form-select @error('status') is-invalid @enderror">
        @foreach ($statuses as $status)
            <option value="{{ $status }}" @selected(old('status', $appointment->status ?? 'dijadwalkan') == $status)>
                {{ ucfirst($status) }}
            </option>
        @endforeach
    </select>
    @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>
<div class="mb-3">
    <label class="form-label">Catatan</label>
    <textarea name="notes" rows="3" class="form-control @error('notes') is-invalid @enderror">{{ old('notes', $appointment->notes ?? '') }}</textarea>
    @error('notes') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>
<button type="submit" class="btn btn-primary">Simpan</button>
<a href="{{ route('appointments.index') }}" class="btn btn-secondary">Batal</a>