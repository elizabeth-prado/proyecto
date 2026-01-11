@extends('layouts.app')

@section('title', 'Crear Usuario Interno')

@section('content')
<div class="card">
    <h2>
        <i class="fas fa-user-plus"></i>
        Crear Nuevo Usuario Interno
    </h2>

    <form action="{{ route('user-admins.store') }}" method="POST" style="margin-top: 20px;">
        @csrf

        <div class="form-group">
            <label for="nombre">
                <i class="fas fa-user"></i> Nombre Completo *
            </label>
            <input type="text" name="nombre" id="nombre" class="form-control" value="{{ old('nombre') }}" required placeholder="Ingrese el nombre completo del usuario">
        </div>

        <div class="form-group">
            <label for="correo">
                <i class="fas fa-envelope"></i> Correo Electrónico *
            </label>
            <input type="email" name="correo" id="correo" class="form-control" value="{{ old('correo') }}" required placeholder="usuario@ejemplo.com">
            <span class="help-text">El correo debe ser único y válido</span>
        </div>

        <div class="form-group">
            <label for="rol">
                <i class="fas fa-user-shield"></i> Rol del Usuario *
            </label>
            <input type="text" name="rol" id="rol" class="form-control" value="{{ old('rol') }}" required placeholder="Ej: Administrador, Editor, Usuario">
            <span class="help-text">Ejemplos: Administrador, Editor, Usuario, Supervisor, etc.</span>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-success">
                <i class="fas fa-save"></i> Guardar Usuario
            </button>
            <a href="{{ route('user-admins.index') }}" class="btn btn-secondary">
                <i class="fas fa-times"></i> Cancelar
            </a>
        </div>
    </form>
</div>
@endsection
