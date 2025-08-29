@extends('layouts.panel')
@section('title', 'proveedores')
@section('content')
<div class= "row">
    <div class= "col">
        <div class= "card shadow">
            <div class="card-header border-0">
                <div class= "d-flex justify-content-between align-itmes-center">
                    <h3 class="mb-0">proveedores</h3>
                    <a href="{{ route('suppliers.export') }}" class="btn btn-success me-2">
                     <i class="fas fa-file-excel me-1"></i>exportar Excel
                    </a>
                    <a href="{{route('suppliers.create')}}" class= "btn btn-primary">
                        <i class= "fas fa-plus"></i> Nuevo Proveedor
                    </a>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table align-items-center table-flush">
                    <thead class= "thead-light">
                    <tr>
         
                        <th scope="col">Nombre</th>
                        <th scope="col">cedula</th>
                        <th scope="col">telefono</th>
                        <th scope="col">fecha de nacimiento</th>
                        <th scope="col">genero</th>
                        <th scope="col">edad</th>
                        <th scope="col">correo electronico</th>
                        <th scope="col">estado civil</th>
                        <th scope="col">direccion</th>
                        <th scope="col">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                            @foreach ($suppliers as $supplier)
                                <tr>
                                    <td>{{ $supplier->name }}</td>
                                    <td>{{ $supplier->identification_card }}</td>
                                    <td>{{ $supplier->telephone }}</td>
                                    <td>{{ $supplier->date_birth }}</td>
                                    <td>{{ $supplier->gender }}</td>
                                    <td>{{ $supplier->age }}</td>
                                    <td>{{ $supplier->email }}</td>
                                    <td>{{ $supplier->marital_status }}</td>
                                    <td>{{ $supplier->address }}</td>

                                    <td style="white-space: nowrap; display: flex; align-items: center;">
                                        <a href="{{ route('suppliers.show', $supplier->id) }}"
                                            class="btn btn-primary btn-sm" style="margin-right: 5px;">
                                            <i class="fas fa-eye">Mostrar</i>
                                        </a>
                                        <a href="{{ route('suppliers.edit', $supplier->id) }}" class="btn btn-info btn-sm"
                                            style="margin-right: 5px">
                                            <i class="fas fa-edit">Editar</i>
                                        </a>
                                        <form action="{{ route('suppliers.destroy', $supplier->id) }}" method="POST"
                                            style="display: inline-block; margin: 0; display: flex; align-items: center;"
                                            onsubmit="return confirm('¿Está seguro que desea eliminar este proveedor? ¡Esta acción no se puede deshacer.!')">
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
                        {{ $suppliers->links() }}
                    </nav>
                </div>
            </div>
        </div>
    </div>


@endsection