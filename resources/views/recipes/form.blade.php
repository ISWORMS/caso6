<div class="pl-lg-4">

    <div class="row">
        <div class="col-lg-6">
            <div class="form-group">
                <label class="form-control-label" for="name">Nombre de Receta</label>
                <input type="text" id="name" name="name" class="form-control form-control-alternative"
                placeholder="Nombre de Receta"
                value="{{ old('name', $recipes->name)}}">
                 </select>
            </div>
        </div>
    </div>


     <div class="row">
        <div class="col-lg-6">
            <div class="form-group">
                <label class="form-control-label" for="name">Descripcion</label>
                <input type="text" id="description" name="description" class="form-control form-control-alternative"
                placeholder="Descripcion"
                value="{{ old('description', $recipes->description)}}">
                 </select>
            </div>
        </div>
    </div>



     <div class="row">
        <div class="col-lg-6">
            <div class="form-group">
                <label class="form-control-label" for="categories">Categoria</label>
                <input type="text" id="categories" name="categories" class="form-control form-control-alternative"
                placeholder="Ingrese la categoria"
                value="{{ old('categories', $recipes->categories)}}">
                 </select>
            </div>
        </div>
    </div>


     <div class="row">
        <div class="col-lg-6">
            <div class="form-group">
                <label class="form-control-label" for="unit_measurement">unidad de medida</label>
                <input type="text" id="unit_measurement" name="unit_measurement" class="form-control form-control-alternative"
                placeholder="Ingrese la unidad de medida"
                value="{{ old('unit_measurement', $recipes->unit_measurement)}}">
                 </select>
            </div>
        </div>
    </div>
    

    </div>

<hr class="my-4"/>

<h6 class="heading-small text-muted mb-4">Guardar</h6>

<div class="pl-lg-4">
    <div class="form-group">
        <button type="submit" class="btn btn-primary">
            <i class="fas fa-save"></i>Guardar Receta
        </button>
    </div>
</div>