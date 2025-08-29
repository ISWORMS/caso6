<div class="pl-lg-4">

    <div class="row">
        <div class="col-lg-6">
            <div class="form-group">
                <label class="form-control-label" for="name">Nombre</label>
                <input type="text" id="name" name="name" class="form-control form-control-alternative"
                placeholder="Nombre"
                value="{{ old('name', $raw_materials->name)}}">
            </select>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-6">
            <div class="form-group">
                <label class="form-control-label" for="descripcion">Descripcion</label>
                <input type="text" id="description" name="description" class="form-control form-control-alternative"
                placeholder="description"
                value="{{ old('description', $raw_materials->description)}}">
            </select>
            </div>
        </div>
    </div>


    <div class="row">
        <div class="col-lg-6">
            <div class="form-group">
                <label class="form-control-label" for="unit_measurement">Unidad de medida</label>
                <input type="text" id="unit_measurement" name="unit_measurement" class="form-control form-control-alternative"
                placeholder="Unidad de medida"
                value="{{ old('unit_measurement', $raw_materials->unit_measurement)}}">
            </select>
            </div>
        </div>
    </div>



    <div class="row">
        <div class="col-lg-6">
            <div class="form-group">
                <label class="form-control-label" for="date_adquisition">fecha de aquisicion</label>
                <input type="date" id="date_adquisition" name="date_adquisition" class="form-control form-control-alternative"
                placeholder="fecha de aquisicion"
                value="{{ old('date_adquisition', $raw_materials->date_adquisition)}}">
            </select>
            </div>
        </div>
    </div>


     <div class="row">
        <div class="col-lg-6">
            <div class="form-group">
                <label class="form-control-label" for="amount">cantidad</label>
                <input type="number" id="amount" name="amount" class="form-control form-control-alternative"
                placeholder="Cantidad"
                value="{{ old('amount', $raw_materials->amount)}}">
            </select>
            </div>
        </div>
    </div>


    

     <div class= "col-lg-6">
        <div class="form-group">
            <label class= "form-control-label" for=subject_id>
                <i class = "fas fa-user-graduate"></i> Seleccionar proveedor

                     </label>
                     <select name="supplier_id" id="supplier_id" class="form-control form-control-alternative">
                        <option disable selected->Seleccionar Proveedor</option>
                        @foreach ($suppliers as $supplier)
                        <option value="{{ $supplier->id }}"
                        {{ old('supplier_id', $raw_materials->supplier_id ?? '')== $supplier->id ? 'selected' : ""}}>
                        {{ $supplier->name}}
                  </option>
                @endforeach
           </select>
           </div>
        </div>



      <div class= "col-lg-6">
        <div class="form-group">
            <label class= "form-control-label" for=subject_id>
                <i class = "fas fa-user-graduate"></i> Seleccionar Responsable

                     </label>
                     <select name="responsible_id" id="responsible_id" class="form-control form-control-alternative">
                        <option disable selected->Seleccionar Reesponsable</option>
                        @foreach ($responsibles as $responsible)
                        <option value="{{ $responsible->id }}"
                        {{ old('responsible_id', $raw_materials->responsible_id ?? '')== $responsible->id ? 'selected' : ""}}>
                        {{ $responsible->name}}
                  </option>
                @endforeach
           </select>
           </div>
        </div>
 



<hr class="my-4"/>

<h6 class="heading-small text-muted mb-4">Guardar</h6>

<div class="pl-lg-4">
    <div class="form-group">
        <button type="submit" class="btn btn-primary">
            <i class="fas fa-save"></i>Guardar materia prima
        </button>
    </div>
</div>
