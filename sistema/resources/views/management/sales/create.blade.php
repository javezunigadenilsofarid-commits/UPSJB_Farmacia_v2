@extends('template.administrador')

@section('title', 'Ventas')
@section('description', 'Registrar una nueva venta')
@section('item_section', 'Inicio')
@section('route_section', route('sales.index'))
@section('section', 'Ventas')
@section('module', 'Nueva')

@section('content')
<div class="card bg-white border-0 shadow-sm border-5 border-top border-secondary">
    <div class="card-body">

        @if ($errors->any())
            <div class="alert alert-danger small py-2">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('sales.store') }}" method="POST">
            @csrf

            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="customer_id" class="form-label small fw-semibold">Cliente</label>
                    <select id="customer_id" name="customer_id"
                            class="form-select @error('customer_id') is-invalid @enderror" required>
                        <option value="">Seleccionar cliente</option>
                        @foreach ($customers as $customer)
                            <option value="{{ $customer->id }}"
                                {{ old('customer_id') == $customer->id ? 'selected' : '' }}>
                                {{ $customer->name }} — DNI {{ $customer->dni }}
                            </option>
                        @endforeach
                    </select>
                    @error('customer_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="d-flex justify-content-between align-items-center mb-2">
                <h6 class="fw-bold mb-0">Medicamentos</h6>
                <button type="button" id="addRow" class="btn btn-sm btn-outline-primary">
                    <i class="bi bi-plus-lg me-1"></i>Agregar medicamento
                </button>
            </div>

            <div class="table-responsive">
                <table class="table align-middle">
                    <thead>
                        <tr>
                            <th style="min-width:260px">Medicamento</th>
                            <th class="text-end">Precio</th>
                            <th style="width:120px">Cantidad</th>
                            <th class="text-end">Subtotal</th>
                            <th style="width:50px"></th>
                        </tr>
                    </thead>
                    <tbody id="itemsBody"></tbody>
                    <tfoot>
                        <tr>
                            <td colspan="3" class="text-end text-secondary">IGV incluido (18%)</td>
                            <td class="text-end" id="igvCell">S/ 0.00</td>
                            <td></td>
                        </tr>
                        <tr>
                            <td colspan="3" class="text-end fw-bold">Total</td>
                            <td class="text-end fw-bold" id="totalCell">S/ 0.00</td>
                            <td></td>
                        </tr>
                    </tfoot>
                </table>
            </div>

            <div class="d-flex justify-content-end gap-2 mt-4">
                <a href="{{ route('sales.index') }}" class="btn btn-outline-secondary">Cancelar</a>
                <button type="submit" class="btn btn-primary">Registrar venta</button>
            </div>
        </form>
    </div>
</div>

@php
    $medicinesJs = $medicines->map(function ($m) {
        return [
            'id'    => $m->id,
            'name'  => $m->name,
            'price' => (float) $m->price,
            'stock' => (int) $m->stock,
        ];
    })->values();
    $oldItemsJs = old('items', []);
@endphp

<script>
(function () {
    const medicines = @json($medicinesJs);
    const oldItems = @json($oldItemsJs);

    const body = document.getElementById('itemsBody');
    let index = 0;
    const money = n => 'S/ ' + n.toFixed(2);

    function addRow(medicineId, amount) {
        const i = index++;
        const tr = document.createElement('tr');

        const tdSelect = document.createElement('td');
        const select = document.createElement('select');
        select.name = `items[${i}][medicine_id]`;
        select.className = 'form-select';
        select.required = true;
        const empty = document.createElement('option');
        empty.value = '';
        empty.textContent = 'Seleccionar...';
        select.appendChild(empty);
        medicines.forEach(m => {
            const opt = document.createElement('option');
            opt.value = m.id;
            opt.textContent = `${m.name} (stock: ${m.stock})`;
            if (String(m.id) === String(medicineId)) opt.selected = true;
            select.appendChild(opt);
        });
        tdSelect.appendChild(select);

        const tdPrice = document.createElement('td');
        tdPrice.className = 'text-end';

        const tdAmount = document.createElement('td');
        const input = document.createElement('input');
        input.type = 'number';
        input.name = `items[${i}][amount]`;
        input.className = 'form-control';
        input.min = 1;
        input.value = amount || 1;
        input.required = true;
        tdAmount.appendChild(input);

        const tdSubtotal = document.createElement('td');
        tdSubtotal.className = 'text-end';

        const tdRemove = document.createElement('td');
        const btn = document.createElement('button');
        btn.type = 'button';
        btn.className = 'btn btn-sm btn-light text-danger';
        btn.innerHTML = '<i class="bi bi-trash"></i>';
        btn.addEventListener('click', () => { tr.remove(); recalc(); });
        tdRemove.appendChild(btn);

        tr.append(tdSelect, tdPrice, tdAmount, tdSubtotal, tdRemove);
        body.appendChild(tr);

        select.addEventListener('change', recalc);
        input.addEventListener('input', recalc);
        recalc();
    }

    function recalc() {
        let total = 0;
        body.querySelectorAll('tr').forEach(tr => {
            const id = tr.querySelector('select').value;
            const amount = parseInt(tr.querySelector('input').value) || 0;
            const medicine = medicines.find(m => String(m.id) === id);
            const price = medicine ? medicine.price : 0;
            const subtotal = price * amount;
            tr.children[1].textContent = medicine ? money(price) : '—';
            tr.children[3].textContent = money(subtotal);
            if (medicine) tr.querySelector('input').max = medicine.stock;
            total += subtotal;
        });
        document.getElementById('totalCell').textContent = money(total);
        document.getElementById('igvCell').textContent = money(total - total / 1.18);
    }

    document.getElementById('addRow').addEventListener('click', () => addRow('', 1));

    if (oldItems.length) {
        oldItems.forEach(item => addRow(item.medicine_id, item.amount));
    } else {
        addRow('', 1);
    }
})();
</script>
@endsection