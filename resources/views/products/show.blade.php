@extends('layouts.panel')
@section('title', 'Productos/mostrar')

@section('content')
    <div class="col-xl-12 order-x1-1">
        <div class="card bg-secondary shadow">
            <div class="card-header bg-white border-0">
                <div class="row align-items-center">
                    <div class="col-8">
                        <h3 class="mb-0">
                            <i class="fas fa-newspaper">Ver producto</i>
                        </h3>
                    </div>
                    <div class="col-4 text-right">
                        <a href="{{ route('products.index') }}" class="btn btn-sm btn-primary">
                            <i class="fas fa list"></i> Volver
                        </a>
                    </div>
                </div>
            </div>

            <div class="card-body">
                <h6 class="heading-small text-muted mb-4">Nombre</h6>
                <div class="pl-lg-4">

                    <div class="row">
                        <div class="col-lg-12">
                            <div class="form-group">
                                <label for="name" class="form-control-label">
                                    <i class="fas fa-user">nombre</i>
                                </label>
                                <p>{{ $products->name }}</p>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-lg-12">
                            <div class="form-group">
                                <label for="sales_price" class="form-control-label">
                                    <i class="fas fa-user">precio de venta</i>
                                </label>
                                <p>{{ $products->sales_price }}</p>
                            </div>
                        </div>
                    </div>

                       <div class="row">
                        <div class="col-lg-12">
                            <div class="form-group">
                                <label for="type" class="form-control-label">
                                    <i class="fas fa-user">tipo</i>
                                </label>
                                <p>{{ $products->type }}</p>
                            </div>
                        </div>
                    </div>


                     <div class="row">
                        <div class="col-lg-12">
                            <div class="form-group">
                                <label for="portions" class="form-control-label">
                                    <i class="fas fa-user">porcion</i>
                                </label>
                                <p>{{ $products->portions }}</p>
                            </div>
                        </div>
                    </div>


                   <div class="row">
                        <div class="col-lg-12">
                            <div class="form-group">
                                <label for="creation_date" class="form-control-label">
                                    <i class="fas fa-user">fecha de creacion</i>
                                </label>
                                <p>{{ $products->creation_date }}</p>
                            </div>
                        </div>
                    </div>


                    <div class="row">
                        <div class="col-lg-12">
                            <div class="form-group">
                                <label for="expiration_date" class="form-control-label">
                                    <i class="fas fa-user">fecha de expiracion</i>
                                </label>
                                <p>{{ $products->expiration_date }}</p>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-lg-12">
                            <div class="form-group">
                                <label class="form-control-label" for=recipe>
                                    <i class="fas fa-user-graduate">nombre</i>
                                </label>
                                <p>{{ $products->recipe->name}}</p>
                            </div>
                        </div>
                    </div>

                  <div class="row">
                     <div class="col-lg-12">
                          <div class="form-group">
                              <label class="form-control-label" for=products>
                          <i class="fas fa-user-graduate">Fecha</i>
                         </label>
                                <p>{{ $products->created_at->format('d-m-y')}}</p>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </div>

@endsection
