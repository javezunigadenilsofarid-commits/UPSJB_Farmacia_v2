<div class="row g-3">
    <div class="col-12 col-md-6">
        <label for="name" class="form-label small text-uppercase fw-semibold">Nombre <span class="text-danger">*</span></label>
        <input type="text"
               name="name"
               id="name"
               value="{{ old('name', $medicine->name) }}"
               maxlength="120"
               class="form-control @error('name') is-invalid @enderror"
               placeholder="Ej. Paracetamol 500 mg"
               required>
        @error('name')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12 col-md-6">
        <label for="category_id" class="form-label small text-uppercase fw-semibold">Categoría <span class="text-danger">*</span></label>
        <select name="category_id"
                id="category_id"
                class="form-select @error('category_id') is-invalid @enderror"
                required>
            <option value="">-- Seleccione una categoría --</option>
            @foreach($categories as $category)
                <option value="{{ $category->id }}" {{ (string) old('category_id', $medicine->category_id) === (string) $category->id ? 'selected' : '' }}>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>
        @error('category_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12 col-md-6">
        <label for="price" class="form-label small text-uppercase fw-semibold">Precio (S/) <span class="text-danger">*</span></label>
        <input type="number"
               step="0.01"
               min="0"
               name="price"
               id="price"
               value="{{ old('price', $medicine->price) }}"
               class="form-control @error('price') is-invalid @enderror"
               placeholder="0.00"
               required>
        @error('price')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12 col-md-6">
        <label for="stock" class="form-label small text-uppercase fw-semibold">Stock <span class="text-danger">*</span></label>
        <input type="number"
               min="0"
               name="stock"
               id="stock"
               value="{{ old('stock', $medicine->stock ?? 0) }}"
               class="form-control @error('stock') is-invalid @enderror"
               placeholder="0"
               required>
        @error('stock')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>