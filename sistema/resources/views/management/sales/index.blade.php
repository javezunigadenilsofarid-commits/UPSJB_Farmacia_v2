@extends('template.administrador')

@section('title', 'Ventas')
@section('description', 'Listado de ventas registradas')
@section('item_section', 'Inicio')
@section('route_section', route('sales.index'))
@section('section', 'Ventas')
@section('module', 'Gestión')

@section('content')
<div class="card bg-white border-0 shadow-sm border-5 border-top border-secondary">
    <div class="card-body">

        @if (session('ok'))
            <div class="alert alert-success small py-2">{{ session('ok') }}</div>
        @endif

        <a href="{{ route('sales.create') }}" class="btn btn-primary mb-3">
            <i class="bi bi-plus-lg me-1"></i> NUEVA VENTA
        </a>

        <p class="text-secondary small text-uppercase mb-3">
            Total de registros encontrados: {{ $sales->count() }}
        </p>

        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>N°</th>
                        <th>Fecha</th>
                        <th>Cliente</th>
                        <th>Vendedor</th>
                        <th class="text-end">IGV</th>
                        <th class="text-end">Total</th>
                        <th class="text-end">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($sales as $sale)
                        <tr>
                            <td>{{ $sale->id }}</td>
                            <td>{{ $sale->date->format('d/m/Y H:i') }}</td>
                            <td>{{ $sale->customer->name }}</td>
                            <td>{{ $sale->user->name }}</td>
                            <td class="text-end">S/ {{ number_format($sale->igv, 2) }}</td>
                            <td class="text-end fw-semibold">S/ {{ number_format($sale->total, 2) }}</td>
                            <td class="text-end">
                                <a href="{{ route('sales.show', $sale) }}" class="btn btn-light btn-sm">
                                    <i class="bi bi-eye me-1"></i>Ver
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-secondary py-4">No hay ventas registradas.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>
</div>
@endsection