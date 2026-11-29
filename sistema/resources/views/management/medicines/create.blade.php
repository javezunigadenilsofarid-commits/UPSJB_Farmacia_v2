@extends('template.administrador')

@section('title', 'Nuevo Medicamento')
@section('name_section', 'Medicamentos')
@section('description', 'Registrar nuevo medicamento')
@section('item_section', 'Inicio')
@section('route_section', route('dashboard.index'))
@section('section', 'Nuevo')
@section('module', 'Gestión')

@section('content')
<div class="card bg-white border-0 shadow-sm border-5 border-top border-secondary">
    <div class="card-body">
        <form action="{{ route('medicines.store') }}" method="POST">
            @csrf

            @include('management.medicines.form')

            <div class="d-flex justify-content-end gap-2 mt-4">
                <a href="{{ route('medicines.index') }}" class="btn btn-light border">Cancelar</a>
                <button type="submit" class="btn btn-primary text-white">Guardar</button>
            </div>
        </form>
    </div>
</div>
@endsection