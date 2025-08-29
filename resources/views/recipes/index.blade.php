@extends('layouts.panel')
@section('title', 'Receta')
@section('content')
<div class= "row">
    <div class= "col">
        <div class= "card shadow">
            <div class="card-header border-0">
                <div class= "d-flex justify-content-between align-itmes-center">
                    <h3 class="mb-0">Receta</h3>
                    <a href="{{ route('recipes.export') }}" class="btn btn-success me-2">
                    <i class="fas fa-file-excel me-1"></i>exportar Excel
                    </a>
                    <a href="{{route('recipes.create')}}" class= "btn btn-primary">
                        <i class= "fas fa-plus"></i> Nueva Receta
                    </a>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table align-items-center table-flush">
                    <thead class= "thead-light">
                    <tr>
         
                        <th scope="col">Nombre</th>
                        <th scope="col">Descripcion</th>
                        <th scope="col">Categorias</th>
                        <th scope="col">unidad de medida</th>
                        <th scope="col">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                            @foreach ($recipes as $recipe)
                                <tr>
                                    <td>{{ $recipe->name }}</td>
                                    <td>{{ $recipe->description }}</td>
                                    <td>{{ $recipe->categories }}</td>
                                    <td>{{ $recipe->unit_measurement }}</td>

                                    <td style="white-space: nowrap; display: flex; align-items: center;">
                                        <a href="{{ route('recipes.show', $recipe->id) }}"
                                            class="btn btn-primary btn-sm" style="margin-right: 5px;">
                                            <i class="fas fa-eye">Mostrar</i>
                                        </a>
                                        <a href="{{ route('recipes.edit', $recipe->id) }}" class="btn btn-info btn-sm"
                                            style="margin-right: 5px">
                                            <i class="fas fa-edit">Editar</i>
                                        </a>
                                        <form action="{{ route('recipes.destroy', $recipe->id) }}" method="POST"
                                            style="display: inline-block; margin: 0; display: flex; align-items: center;"
                                            onsubmit="return confirm('¿Está seguro que desea eliminar esta receta? ¡Esta acción no se puede deshacer.!')">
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
                        {{ $recipes->links() }}
                    </nav>
                </div>
            </div>
        </div>
    </div>


@endsection