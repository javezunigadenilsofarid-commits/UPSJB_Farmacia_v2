@extends('template.administrador')

@section('title', 'Reportes')
@section('description', 'Resumen de ventas e inventario')
@section('item_section', 'Inicio')
@section('route_section', route('reports.index'))
@section('section', 'Reportes')
@section('module', 'Principal')

@section('content')

{{-- Filtro de fechas --}}
<div class="card bg-white border-0 shadow-sm mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('reports.index') }}" class="row g-3 align-items-end">
            <div class="col-md-4">
                <label for="from" class="form-label small fw-semibold">Desde</label>
                <input type="date" id="from" name="from" class="form-control"
                       value="{{ $from->format('Y-m-d') }}">
            </div>
            <div class="col-md-4">
                <label for="to" class="form-label small fw-semibold">Hasta</label>
                <input type="date" id="to" name="to" class="form-control"
                       value="{{ $to->format('Y-m-d') }}">
            </div>
            <div class="col-md-4">
                <button type="submit" class="btn btn-primary w-100">
                    <i class="bi bi-funnel me-1"></i>Filtrar
                </button>
            </div>
        </form>
    </div>
</div>

{{-- Indicadores --}}
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card bg-white border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="text-secondary small text-uppercase">Ventas realizadas</div>
                <div class="fs-3 fw-bold">{{ $totalSales }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card bg-white border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="text-secondary small text-uppercase">Monto vendido</div>
                <div class="fs-3 fw-bold">S/ {{ number_format($totalAmount, 2) }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card bg-white border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="text-secondary small text-uppercase">IGV incluido</div>
                <div class="fs-3 fw-bold">S/ {{ number_format($totalIgv, 2) }}</div>
            </div>
        </div>
    </div>
</div>

<div class="row g-3 mb-4">
    {{-- Ventas por día --}}
    <div class="col-lg-6">
        <div class="card bg-white border-0 shadow-sm h-100">
            <div class="card-body">
                <h6 class="fw-bold mb-3">Ventas por día</h6>
                <div class="table-responsive">
                    <table class="table table-sm align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Fecha</th>
                                <th class="text-end">Ventas</th>
                                <th class="text-end">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($salesByDay as $row)
                                <tr>
                                    <td>{{ \Carbon\Carbon::parse($row->day)->format('d/m/Y') }}</td>
                                    <td class="text-end">{{ $row->qty }}</td>
                                    <td class="text-end">S/ {{ number_format($row->total, 2) }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center text-secondary py-3">Sin ventas en este rango.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    {{-- Más vendidos --}}
    <div class="col-lg-6">
        <div class="card bg-white border-0 shadow-sm h-100">
            <div class="card-body">
                <h6 class="fw-bold mb-3">Medicamentos más vendidos</h6>
                <div class="table-responsive">
                    <table class="table table-sm align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Medicamento</th>
                                <th class="text-end">Unidades</th>
                                <th class="text-end">Ingresos</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($topMedicines as $row)
                                <tr>
                                    <td>{{ $row->name }}</td>
                                    <td class="text-end">{{ $row->units }}</td>
                                    <td class="text-end">S/ {{ number_format($row->revenue, 2) }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center text-secondary py-3">Sin ventas en este rango.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-3">
    {{-- Stock bajo --}}
    <div class="col-lg-6">
        <div class="card bg-white border-0 shadow-sm h-100">
            <div class="card-body">
                <h6 class="fw-bold mb-3">Stock bajo (10 unidades o menos)</h6>
                <div class="table-responsive">
                    <table class="table table-sm align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Medicamento</th>
                                <th class="text-end">Stock</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($lowStock as $medicine)
                                <tr>
                                    <td>{{ $medicine->name }}</td>
                                    <td class="text-end">
                                        <span class="badge {{ $medicine->stock == 0 ? 'text-bg-danger' : 'text-bg-warning' }}">
                                            {{ $medicine->stock }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="2" class="text-center text-secondary py-3">Todo el stock está en orden.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    {{-- Por vencer --}}
    <div class="col-lg-6">
        <div class="card bg-white border-0 shadow-sm h-100">
            <div class="card-body">
                <h6 class="fw-bold mb-3">Vencidos o por vencer (30 días)</h6>
                <div class="table-responsive">
                    <table class="table table-sm align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Medicamento</th>
                                <th class="text-end">Vence</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($expiring as $medicine)
                                @php $date = \Carbon\Carbon::parse($medicine->expiration_date); @endphp
                                <tr>
                                    <td>{{ $medicine->name }}</td>
                                    <td class="text-end">
                                        <span class="badge {{ $date->isPast() ? 'text-bg-danger' : 'text-bg-warning' }}">
                                            {{ $date->format('d/m/Y') }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="2" class="text-center text-secondary py-3">Ningún medicamento próximo a vencer.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection