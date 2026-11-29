<div class="row">
    <div class="col-md-6 mb-3">
        <label for="name" class="form-label small fw-semibold">Nombre completo</label>
        <input type="text" id="name" name="name"
               value="{{ old('name', $customer->name ?? '') }}"
               class="form-control @error('name') is-invalid @enderror"
               maxlength="150" required>
        @error('name')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6 mb-3">
        <label for="dni" class="form-label small fw-semibold">DNI</label>
        <input type="text" id="dni" name="dni"
               value="{{ old('dni', $customer->dni ?? '') }}"
               class="form-control @error('dni') is-invalid @enderror"
               maxlength="8" inputmode="numeric" pattern="[0-9]{8}" required>
        @error('dni')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6 mb-3">
        <label for="phone" class="form-label small fw-semibold">Teléfono</label>
        <input type="text" id="phone" name="phone"
               value="{{ old('phone', $customer->phone ?? '') }}"
               class="form-control @error('phone') is-invalid @enderror"
               maxlength="9" inputmode="numeric" pattern="[0-9]{9}" required>
        @error('phone')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6 mb-3">
        <label for="age" class="form-label small fw-semibold">Edad</label>
        <input type="number" id="age" name="age"
               value="{{ old('age', $customer->age ?? '') }}"
               class="form-control @error('age') is-invalid @enderror"
               min="0" max="120" required>
        @error('age')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>