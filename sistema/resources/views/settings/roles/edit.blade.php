@extends('template.administrador')

@section('title', 'Roles')
@section('description', 'Editar rol')
@section('item_section', 'Inicio')
@section('route_section', route('roles.index'))
@section('section', 'Roles')
@section('module', 'Editar')

@section('content')
<div class="card bg-white border-0 shadow-sm border-5 border-top border-secondary">
    <div class="card-body">
        <form action="{{ route('roles.update', $role) }}" method="POST">
            @csrf
            @method('PUT')

            @include('settings.roles.form')

            <div class="d-flex justify-content-end gap-2 mt-4">
                <a href="{{ route('roles.index') }}" class="btn btn-outline-secondary">Cancelar</a>
                <button type="submit" class="btn btn-primary">Actualizar</button>
            </div>
        </form>
    </div>
</div>
@endsection