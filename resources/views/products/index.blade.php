@extends('layouts.panel')
@section('title', 'productos/mostrar')

@section('content')
    <div class="row">
        <div class="col">
            <div class="card shadow">
                <div class="card-header border-0">
                    <div class="d-flex justify-content-between align-items-center">
                        <h3 class="mb-0">productos</h3>
                        <a href="{{ route('products.export') }}" class="btn btn-success me-2">
                        <i class="fas fa-file-excel me-1"></i>exportar Excel
                        </a>
                        <a href="{{ route('products.create') }}" class="btn btn-primary">
                            <i class="fas fa-plus">Nuevo producto</i>
                        </a>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table align-items-center table-flush">
                        <thead class="thead-light">
                            <tr>
                                <th scope="col">Nombre</th>
                                <th scope="col">Descripcion</th>
                                <th scope="col">Type</th>
                                <th scope="col">Porciones</th>
                                <th scope="col">Precio de venta</th>
                                <th scope="col">Receta</th>
                                <th scope="col">Acciones</th>

                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($products as $product)
                                <tr>
                                    <td>{{ $product->name }}</td>
                                    <td>{{ $product->description }}</td>
                                    <td>{{ $product->type }}</td>
                                    <td>{{ $product->portions }}</td>
                                    <td>{{ $product->sales_price }}</td>
                                    <span class= "badge badge-pill badge-primary">{{$product->id}}</span>
                                    <td>
                                    {{$product->recipe->name}}
                                    </td>
                                    <td style="white-space: nowrap; display: flex; align-items: center;">
                                        <a href="{{ route('products.show', $product->id) }}"
                                            class="btn btn-primary btn-sm" style="margin-right: 5px;">
                                            <i class="fas fa-eye">Mostrar</i>
                                        </a>
                                        <a href="{{ route('products.edit', $product->id) }}" class="btn btn-info btn-sm"
                                            style="margin-right: 5px">
                                            <i class="fas fa-edit">Editar</i>
                                        </a>
                                        <form action="{{ route('products.destroy', $product->id) }}" method="POST"
                                            style="display: inline-block; margin: 0; display: flex; align-items: center;"
                                            onsubmit="return confirm('¿Está seguro que desea eliminar este producto? ¡Esta acción no se puede deshacer.!')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm">
                                                <i class="fas fa-trash">Eliminar</i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="card-footer py-4">
                    <nav aria-label="..." class="d-flex flex-wrap justify-content-center justify-content-lg-start">
                        {{ $products->links() }}
                    </nav>
                </div>
            </div>
        </div>
    </div>


@endsection
