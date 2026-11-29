@extends('template.administrador')

@section('title', 'Clientes')
@section('description', 'Registrar un nuevo cliente')
@section('item_section', 'Inicio')
@section('route_section', route('customers.index'))
@section('section', 'Clientes')
@section('module', 'Nuevo')

@section('content')
<div class="card bg-white border-0 shadow-sm border-5 border-top border-secondary">
    <div class="card-body">
        <form action="{{ route('customers.store') }}" method="POST">
            @csrf

            @include('management.customers.form')

            <div class="d-flex justify-content-end gap-2 mt-4">
                <a href="{{ route('customers.index') }}" class="btn btn-outline-secondary">Cancelar</a>
                <button type="submit" class="btn btn-primary">Guardar</button>
            </div>
        </form>
    </div>
</div>
@endsection