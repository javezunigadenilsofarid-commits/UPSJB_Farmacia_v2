@extends('template.administrador')

@section('title', 'Dashboard')
@section('description', 'Resumen general del sistema')
@section('item_section', 'Inicio')
@section('route_section', route('dashboard.index'))
@section('section', 'Dashboard')
@section('module', 'Principal')

@section('content')

{{-- Indicadores --}}
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="card bg-white border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="text-secondary small text-uppercase">Ventas de hoy</div>
                <div class="fs-3 fw-bold">{{ $todayCount }}</div>
                <div class="text-secondary small">S/ {{ number_format($todayAmount, 2) }}</div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card bg-white border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="text-secondary small text-uppercase">Ventas del mes</div>
                <div class="fs-3 fw-bold">S/ {{ number_format($monthAmount, 2) }}</div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card bg-white border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="text-secondary small text-uppercase">Clientes</div>
                <div class="fs-3 fw-bold">{{ $totalCustomers }}</div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card bg-white border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="text-secondary small text-uppercase">Medicamentos</div>
                <div class="fs-3 fw-bold">{{ $totalMedicines }}</div>
                <div class="small {{ $lowStockCount > 0 ? 'text-danger' : 'text-secondary' }}">
                    {{ $lowStockCount }} con stock bajo
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-3">
    {{-- Últimas ventas --}}
    <div class="col-lg-7">
        <div class="card bg-white border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="fw-bold mb-0">Últimas ventas</h6>
                    <a href="{{ route('sales.index') }}" class="small text-decoration-none">Ver todas</a>
                </div>
                <div class="table-responsive">
                    <table class="table table-sm align-middle mb-0">
                        <thead>
                            <tr>
                                <th>N°</th>
                                <th>Cliente</th>
                                <th>Fecha</th>
                                <th class="text-end">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($recentSales as $sale)
                                <tr>
                                    <td>
                                        <a href="{{ route('sales.show', $sale) }}" class="text-decoration-none">
                                            {{ $sale->id }}
                                        </a>
                                    </td>
                                    <td>{{ $sale->customer->name }}</td>
                                    <td>{{ $sale->date->format('d/m/Y H:i') }}</td>
                                    <td class="text-end">S/ {{ number_format($sale->total, 2) }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center text-secondary py-3">Aún no hay ventas.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    {{-- Stock bajo --}}
    <div class="col-lg-5">
        <div class="card bg-white border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="fw-bold mb-0">Stock bajo</h6>
                    <a href="{{ route('reports.index') }}" class="small text-decoration-none">Ver reportes</a>
                </div>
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
</div>

@endsection