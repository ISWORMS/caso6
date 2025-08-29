@extends('layouts.panel')
@section('title', 'Proveedor/Mostrar')

@section('content')
    <div class="col-xl-12 order-x1-1">
        <div class="card bg-secondary shadow">
            <div class="card-header bg-white border-0">
                <div class="row align-items-center">
                    <div class="col-8">
                        <h3 class="mb-0">
                            <i class="fas fa-newspaper">Ver Proveedor</i>
                        </h3>
                    </div>
                    <div class="col-4 text-right">
                        <a href="{{ route('suppliers.index') }}" class="btn btn-sm btn-primary">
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
                                <p>{{ $suppliers->name }}</p>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-lg-12">
                            <div class="form-group">
                                <label for="identification_card" class="form-control-label">
                                    <i class="fas fa-user">Cedula</i>
                                </label>
                                <p>{{ $suppliers->identification_card }}</p>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-lg-12">
                            <div class="form-group">
                                <label for="telephone" class="form-control-label">
                                    <i class="fas fa-user">Telefono</i>
                                </label>
                                <p>{{ $suppliers->telephone }}</p>
                            </div>
                        </div>
                    </div>


                 <div class="row">
                        <div class="col-lg-12">
                            <div class="form-group">
                                <label for="date_birth" class="form-control-label">
                                    <i class="fas fa-user">Fecha de nacimiento</i>
                                </label>
                                <p>{{ $suppliers->date_birth }}</p>
                            </div>
                        </div>
                    </div>

                     <div class="row">
                        <div class="col-lg-12">
                            <div class="form-group">
                                <label for="gender" class="form-control-label">
                                    <i class="fas fa-user">Genero</i>
                                </label>
                                <p>{{ $suppliers->gender }}</p>
                            </div>
                        </div>
                    </div>

                     <div class="row">
                        <div class="col-lg-12">
                            <div class="form-group">
                                <label for="age" class="form-control-label">
                                    <i class="fas fa-user">Edad</i>
                                </label>
                                <p>{{ $suppliers->age }}</p>
                            </div>
                        </div>
                    </div>


                     <div class="row">
                        <div class="col-lg-12">
                            <div class="form-group">
                                <label for="email" class="form-control-label">
                                    <i class="fas fa-user">Correo electronico</i>
                                </label>
                                <p>{{ $suppliers->email }}</p>
                            </div>
                        </div>
                    </div>


                     <div class="row">
                        <div class="col-lg-12">
                            <div class="form-group">
                                <label for="marital_status" class="form-control-label">
                                    <i class="fas fa-user">Estado civil</i>
                                </label>
                                <p>{{ $suppliers->marital_status }}</p>
                            </div>
                        </div>
                    </div>


                     <div class="row">
                        <div class="col-lg-12">
                            <div class="form-group">
                                <label for="address" class="form-control-label">
                                    <i class="fas fa-user">Direccion</i>
                                </label>
                                <p>{{ $suppliers->address }}</p>
                            </div>
                        </div>
                    </div>


                </div>
            </div>

        </div>
    </div>

@endsection