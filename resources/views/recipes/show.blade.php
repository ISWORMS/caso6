@extends('layouts.panel')
@section('title', 'Receta/Mostrar')

@section('content')
    <div class="col-xl-12 order-x1-1">
        <div class="card bg-secondary shadow">
            <div class="card-header bg-white border-0">
                <div class="row align-items-center">
                    <div class="col-8">
                        <h3 class="mb-0">
                            <i class="fas fa-newspaper">Ver Receta</i>
                        </h3>
                    </div>
                    <div class="col-4 text-right">
                        <a href="{{ route('recipes.index') }}" class="btn btn-sm btn-primary">
                            <i class="fas fa list"></i> Volver
                        </a>
                    </div>
                </div>
            </div>


                    <div class="row">
                        <div class="col-lg-12">
                            <div class="form-group">
                                <label for="name" class="form-control-label">
                                    <i class="fas fa-user">Nombre</i>
                                </label>
                                <p>{{ $recipes->name }}</p>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-lg-12">
                            <div class="form-group">
                                <label for="description" class="form-control-label">
                                    <i class="fas fa-user">Descripcion</i>
                                </label>
                                <p>{{ $recipes->description }}</p>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-lg-12">
                            <div class="form-group">
                                <label for="categories" class="form-control-label">
                                    <i class="fas fa-user">Categorias</i>
                                </label>
                                <p>{{ $recipes->categories }}</p>
                            </div>
                        </div>
                    </div>


                     <div class="row">
                        <div class="col-lg-12">
                            <div class="form-group">
                                <label for="unit_measurement" class="form-control-label">
                                    <i class="fas fa-user">Unidad de Medida</i>
                                </label>
                                <p>{{ $recipes->unit_measurement }}</p>
                            </div>
                        </div>
                    </div>


                </div>
            </div>

        </div>
    </div>

@endsection