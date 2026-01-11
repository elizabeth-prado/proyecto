@extends('layouts.app')

@section('title', 'Gestión de Productos')

@section('content')
<div class="card">
    <div class="page-header">
        <h2>
            <i class="fas fa-box"></i>
            Listado de Productos
        </h2>
        <a href="{{ route('products.create') }}" class="btn btn-success">
            <i class="fas fa-plus"></i>
            Nuevo Producto
        </a>
    </div>

    @if($products->count() > 0)
        <table class="table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Precio</th>
                    <th>Stock</th>
                    <th>Categoría</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach($products as $product)
                    <tr>
                        <td><span class="badge">#{{ $product->id }}</span></td>
                        <td><strong>{{ $product->nombre }}</strong></td>
                        <td><strong style="color: #10b981;">${{ number_format($product->precio, 2) }}</strong></td>
                        <td>
                            @if($product->stock > 10)
                                <span class="badge badge-success">
                                    <i class="fas fa-check-circle"></i> {{ $product->stock }} unidades
                                </span>
                            @elseif($product->stock > 0)
                                <span class="badge badge-warning">
                                    <i class="fas fa-exclamation-circle"></i> {{ $product->stock }} unidades
                                </span>
                            @else
                                <span class="badge badge-danger">
                                    <i class="fas fa-times-circle"></i> Sin stock
                                </span>
                            @endif
                        </td>
                        <td>
                            @if($product->category)
                                <span class="badge">
                                    <i class="fas fa-tag"></i> {{ $product->category->nombre }}
                                </span>
                            @else
                                <span style="color: #94a3b8;">Sin categoría</span>
                            @endif
                        </td>
                        <td class="actions">
                            <a href="{{ route('products.edit', $product) }}" class="btn btn-warning">
                                <i class="fas fa-edit"></i> Editar
                            </a>
                            <form action="{{ route('products.destroy', $product) }}" method="POST" style="display: inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger" onclick="return confirm('¿Está seguro de eliminar este producto?')">
                                    <i class="fas fa-trash"></i> Eliminar
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <div class="empty-state">
            <i class="fas fa-inbox"></i>
            <p style="font-size: 18px; margin-top: 20px; color: #64748b;">No hay productos registrados aún.</p>
            <a href="{{ route('products.create') }}" class="btn btn-success" style="margin-top: 20px;">
                <i class="fas fa-plus"></i> Crear Primer Producto
            </a>
        </div>
    @endif
</div>
@endsection
