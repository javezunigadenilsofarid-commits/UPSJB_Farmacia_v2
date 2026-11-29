<div class="row">
    <div class="col-md-6 mb-3">
        <label for="name" class="form-label small fw-semibold">Nombre completo</label>
        <input type="text" id="name" name="name"
               value="{{ old('name', $user->name ?? '') }}"
               class="form-control @error('name') is-invalid @enderror"
               maxlength="100" required>
        @error('name')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6 mb-3">
        <label for="dni" class="form-label small fw-semibold">DNI</label>
        <input type="text" id="dni" name="dni"
               value="{{ old('dni', $user->dni ?? '') }}"
               class="form-control @error('dni') is-invalid @enderror"
               maxlength="20">
        @error('dni')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6 mb-3">
        <label for="email" class="form-label small fw-semibold">Correo electrónico</label>
        <input type="email" id="email" name="email"
               value="{{ old('email', $user->email ?? '') }}"
               class="form-control @error('email') is-invalid @enderror"
               maxlength="100" required>
        @error('email')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6 mb-3">
        <label for="role_id" class="form-label small fw-semibold">Rol</label>
        <select id="role_id" name="role_id"
                class="form-select @error('role_id') is-invalid @enderror" required>
            <option value="">Seleccionar rol</option>
            @foreach ($roles as $role)
                <option value="{{ $role->id }}"
                    {{ old('role_id', $user->role_id ?? '') == $role->id ? 'selected' : '' }}>
                    {{ $role->name }}
                </option>
            @endforeach
        </select>
        @error('role_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6 mb-3">
        <label for="password" class="form-label small fw-semibold">Contraseña</label>
        <input type="password" id="password" name="password"
               class="form-control @error('password') is-invalid @enderror"
               minlength="6" autocomplete="new-password"
               {{ isset($user) ? '' : 'required' }}>
        @if (isset($user))
            <div class="form-text">Déjala vacía para mantener la actual.</div>
        @endif
        @error('password')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>