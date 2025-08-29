@extends('layouts.panel')
@section('title', 'Materia prima')

@section('content')
    <div class="row">
        <div class="col">
            <div class="card shadow">
                <div class="card-header border-0">
                    <div class="d-flex justify-content-between align-items-center">
                        <h3 class="mb-0">Materia prima</h3>
                        <a href="{{ route('raw_materials.export') }}" class="btn btn-success me-2">
                        <i class="fas fa-file-excel me-1"></i>exportar Excel
                        </a>
                        <a href="{{ route('raw_materials.create') }}" class="btn btn-primary">
                            <i class="fas fa-plus">Nueva Materia prima</i>
                        </a>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table align-items-center table-flush">
                        <thead class="thead-light">
                            <tr>
                                <th scope="col">Nombre</th>
                                <th scope="col">Descripcion</th>
                                <th scope="col">unidad de medida</th>
                                <th scope="col">fecha de aquisicion</th>
                                <th scope="col">cantidad</th>
                                <th scope="col">proveedor</th>
                                <th scope="col">responsable</th>
                                <th scope="col">fecha de registro</th>
                                <th scope="col">Acciones</th>

                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($raw_materials as $raw_material)
                                <tr>
                                    <td>{{ $raw_material->name }}</td>
                                    <td>{{ $raw_material->description }}</td>
                                    <td>{{ $raw_material->unit_measurement }}</td>
                                    <td>{{ $raw_material->date_adquisition }}</td>
                                    <td>{{ $raw_material->amount }}</td>
                                    <span class= "badge badge-pill badge-primary">{{$raw_material->id}}</span>
                                    <td>
                                    {{$raw_material->supplier->name}}
                                    </td>
                                    <td>
                                    {{$raw_material->responsible->name}}
                                    </td>
                                    <td>
                                    {{$raw_material->created_at->format('d-m-y')}}
                                    </td>
                                    <td style="white-space: nowrap; display: flex; align-items: center;">
                                        <a href="{{ route('raw_materials.show', $raw_material->id) }}"
                                            class="btn btn-primary btn-sm" style="margin-right: 5px;">
                                            <i class="fas fa-eye">Mostrar</i>
                                        </a>
                                        <a href="{{ route('raw_materials.edit', $raw_material->id) }}" class="btn btn-info btn-sm"
                                            style="margin-right: 5px">
                                            <i class="fas fa-edit">Editar</i>
                                        </a>
                                        <form action="{{ route('raw_materials.destroy', $raw_material->id) }}" method="POST"
                                            style="display: inline-block; margin: 0; display: flex; align-items: center;"
                                            onsubmit="return confirm('¿Está seguro que desea eliminar esta materia prima? ¡Esta acción no se puede deshacer.!')">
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
                        {{ $raw_materials->links() }}
                    </nav>
                </div>
            </div>
        </div>
    </div>


@endsection
