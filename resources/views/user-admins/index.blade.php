@extends('layouts.app')

@section('title', 'Gestión de Usuarios Internos')

@section('content')
<div class="card">
    <div class="page-header">
        <h2>
            <i class="fas fa-users"></i>
            Listado de Usuarios Internos
        </h2>
        <a href="{{ route('user-admins.create') }}" class="btn btn-success">
            <i class="fas fa-user-plus"></i>
            Nuevo Usuario
        </a>
    </div>

    @if($userAdmins->count() > 0)
        <table class="table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Correo Electrónico</th>
                    <th>Rol</th>
                </tr>
            </thead>
            <tbody>
                @foreach($userAdmins as $userAdmin)
                    <tr>
                        <td><span class="badge">#{{ $userAdmin->id }}</span></td>
                        <td>
                            <strong>
                                <i class="fas fa-user"></i> {{ $userAdmin->nombre }}
                            </strong>
                        </td>
                        <td>
                            <a href="mailto:{{ $userAdmin->correo }}" style="color: #3b82f6; text-decoration: none;">
                                <i class="fas fa-envelope"></i> {{ $userAdmin->correo }}
                            </a>
                        </td>
                        <td>
                            <span class="badge badge-warning">
                                <i class="fas fa-user-shield"></i> {{ $userAdmin->rol }}
                            </span>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <div class="empty-state">
            <i class="fas fa-users-slash"></i>
            <p style="font-size: 18px; margin-top: 20px; color: #64748b;">No hay usuarios internos registrados aún.</p>
            <a href="{{ route('user-admins.create') }}" class="btn btn-success" style="margin-top: 20px;">
                <i class="fas fa-user-plus"></i> Crear Primer Usuario
            </a>
        </div>
    @endif
</div>
@endsection
