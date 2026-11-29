@extends('template.administrador')

@section('title', 'Usuarios')
@section('description', 'Editar usuario')
@section('item_section', 'Inicio')
@section('route_section', route('users.index'))
@section('section', 'Usuarios')
@section('module', 'Editar')

@section('content')
<div class="card bg-white border-0 shadow-sm border-5 border-top border-secondary">
    <div class="card-body">
        <form action="{{ route('users.update', $user) }}" method="POST">
            @csrf
            @method('PUT')

            @include('settings.users.form')

            <div class="d-flex justify-content-end gap-2 mt-4">
                <a href="{{ route('users.index') }}" class="btn btn-outline-secondary">Cancelar</a>
                <button type="submit" class="btn btn-primary">Actualizar</button>
            </div>
        </form>
    </div>
</div>
@endsection