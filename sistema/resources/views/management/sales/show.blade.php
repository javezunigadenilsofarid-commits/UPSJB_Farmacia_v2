@extends('template.administrador')

@section('title', 'Ventas')
@section('description', 'Detalle de la venta N° ' . $sale->id)
@section('item_section', 'Inicio')
@section('route_section', route('sales.index'))
@section('section', 'Ventas')
@section('module', 'Detalle')

@section('content')
<div class="card bg-white border-0 shadow-sm border-5 border-top border-secondary">
    <div class="card-body">

        @if (session('ok'))
            <div class="alert alert-success small py-2">{{ session('ok') }}</div>
        @endif

        <div class="row mb-4 small">
            <div class="col-md-3"><span class="text-secondary">Venta N°</span><div class="fw-semibold">{{ $sale->id }}</div></div>
            <div class="col-md-3"><span class="text-secondary">Fecha</span><div class="fw-semibold">{{ $sale->date->format('d/m/Y H:i') }}</div></div>
            <div class="col-md-3"><span class="text-secondary">Cliente</span><div class="fw-semibold">{{ $sale->customer->name }}</div></div>
            <div class="col-md-3"><span class="text-secondary">Vendedor</span><div class="fw-semibold">{{ $sale->user->name }}</div></div>
        </div>

        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>Medicamento</th>
                        <th class="text-end">Precio unit.</th>
                        <th class="text-end">Cantidad</th>
                        <th class="text-end">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($sale->details as $detail)
                        <tr>
                            <td>{{ $detail->medicine->name }}</td>
                            <td class="text-end">S/ {{ number_format($detail->price_unit, 2) }}</td>
                            <td class="text-end">{{ $detail->amount }}</td>
                            <td class="text-end">S/ {{ number_format($detail->subtotal, 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="3" class="text-end text-secondary">IGV incluido</td>
                        <td class="text-end">S/ {{ number_format($sale->igv, 2) }}</td>
                    </tr>
                    <tr>
                        <td colspan="3" class="text-end fw-bold">Total</td>
                        <td class="text-end fw-bold">S/ {{ number_format($sale->total, 2) }}</td>
                    </tr>
                </tfoot>
            </table>
        </div>

        <a href="{{ route('sales.index') }}" class="btn btn-outline-secondary">Volver al listado</a>
    </div>
</div>
@endsection