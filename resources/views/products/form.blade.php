<div class="pl-lg-4">

    <div class="row">
        <div class="col-lg-6">
            <div class="form-group">
                <label class="form-control-label" for="name">Nombre de producto</label>
                <input type="text" id="name" name="name" class="form-control form-control-alternative"
                placeholder="Nombre de producto"
                value="{{ old('name', $products->name)}}">
                 </select>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-6">
            <div class="form-group">
                <label class="form-control-label" for="description">Descripcion</label>
                <input type="text" id="description" name="description" class="form-control form-control-alternative"
                placeholder="Descripcion"
                value="{{ old('description', $products->description)}}">
                 </select>
            </div>
        </div>
    </div>

     <div class="row">
        <div class="col-lg-6">
            <div class="form-group"> 
                <label for="type">Tipo</label>
                <select name="type" id="type" class="form-control">
                    <option value="" disabled>Seleccionar Tipo</option>
                    <option value="Pasteles" {{ old('type', $products->type ?? '') == 'Pasteles' ? 'selected' : '' }}>Pasteles</option>
                    <option value="Galletas" {{ old('type', $products->type ?? '') == 'Galletas' ? 'selected' : '' }}>Galletas</option>
                    <option value="Pan Dulce" {{ old('type', $products->type ?? '') == 'Pan Dulce' ? 'selected' : '' }}>Pan Dulces</option>
                    <option value="Pan Simple" {{ old('type', $products->type ?? '') == 'Pan Simple' ? 'selected' : '' }}>Pan Simple</option>
                </select>
            </div>
        </div>
    </div>



     <div class="row">
        <div class="col-lg-6">
            <div class="form-group">
                <label class="form-control-label" for="portions">porciones </label>
                <input type="text" id="portions" name="portions" class="form-control form-control-alternative"
                placeholder="porciones"
                value="{{ old('portions', $products->portions)}}">
                 </select>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-6">
            <div class="form-group">
                <label class="form-control-label" for="sales_price">precio de venta</label>
                <input type="number" id="sales_price" name="sales_price" class="form-control form-control-alternative"
                placeholder="Precio de venta"
                value="{{ old('sales_price', $products->sales_price)}}">
                 </select>
            </div>
        </div>
    </div>


    <div class= "col-lg-6">
        <div class="form-group">
            <label class= "form-control-label" for=subject_id>
                <i class = "fas fa-user-graduate"></i> Seleccionar Receta

                     </label>
                     <select name="recipe_id" id="recipe_id" class="form-control form-control-alternative">
                        <option disable selected->Seleccionar Receta</option>
                        @foreach ($recipes as $recipe)
                        <option value=" {{ $recipe->id }}"
                        {{ old('recipe_id', $products->recipe_id ?? '')== $recipe->id ? 'selected' : ""}}>
                        {{ $recipe->name}}
                  </option>
                @endforeach
                </select>
           </div>
        </div>
    </div>




<hr class="my-4"/>

<h6 class="heading-small text-muted mb-4">Guardar</h6>

<div class="pl-lg-4">
    <div class="form-group">
        <button type="submit" class="btn btn-primary">
            <i class="fas fa-save"></i>Guardar producto
        </button>
    </div>
</div>
