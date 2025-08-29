<div class="pl-lg-4">

    <div class="row">
        <div class="col-lg-6">
            <div class="form-group">
                <label class="form-control-label" for="name">Nombre de Proveedor</label>
                <input type="text" id="name" name="name" class="form-control form-control-alternative"
                placeholder="Nombre de Proveedor"
                value="{{ old('name', $suppliers->name)}}">
                 </select>
            </div>
        </div>
    </div>


     <div class="row">
        <div class="col-lg-6">
            <div class="form-group">
                <label class="form-control-label" for="name">Cedula</label>
                <input type="text" id="identification_card" name="identification_card" class="form-control form-control-alternative"
                placeholder="Cedula"
                value="{{ old('identification_card', $suppliers->identification_card)}}">
                 </select>
            </div>
        </div>
    </div>



     <div class="row">
        <div class="col-lg-6">
            <div class="form-group">
                <label class="form-control-label" for="telephone">Numero de telefono</label>
                <input type="text" id="telephone" name="telephone" class="form-control form-control-alternative"
                placeholder="Ingrese su numero de telefono"
                value="{{ old('telephone', $suppliers->telephone)}}">
                 </select>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-6">
            <div class="form-group">
                <label class="form-control-label" for="date_birth">Fecha de nacimiento</label>
                <input type="date" id="date_birth" name="date_birth" class="form-control form-control-alternative"
                placeholder="Ingrese su fecha de nacimiento"
                value="{{ old('date_birth', $suppliers->date_birth)}}">
                 </select>
            </div>
        </div>
    </div>

     <div class="row">
        <div class="col-lg-6">
            <div class="form-group"> 
                <label for="type">Genero</label>
                <select name="gender" id="gender" class="form-control">
                    <option value="" disabled>Seleccionar Genero</option>
                    <option value="Femenino" {{ old('gender', $suppliers->gender ?? '') == 'Masculino' ? 'selected' : '' }}>Masculino</option>
                    <option value="Masculino" {{ old('gender', $suppliers->gender ?? '') == 'Femenino' ? 'selected' : '' }}>Femenino</option>
                </select>
            </div>
        </div>
    </div>


     <div class="row">
        <div class="col-lg-6">
            <div class="form-group">
                <label class="form-control-label" for="age">Edad</label>
                <input type="text" id="age" name="age" class="form-control form-control-alternative"
                placeholder="Ingrese su edad"
                value="{{ old('age', $suppliers->age)}}">
                 </select>
            </div>
        </div>
    </div>


     <div class="row">
        <div class="col-lg-6">
            <div class="form-group">
                <label class="form-control-label" for="email">Correo electronico</label>
                <input type="text" id="email" name="email" class="form-control form-control-alternative"
                placeholder="Ingrese su correo electronico"
                value="{{ old('email', $suppliers->email)}}">
                 </select>
            </div>
        </div>
    </div>

     <div class="row">
        <div class="col-lg-6">
            <div class="form-group"> 
                <label for="type">Estado Civil</label>
                <select name="marital_status" id="marital_status" class="form-control">
                    <option value="" disabled>Seleccionar Estado Civil</option>
                    <option value="Soltero/a" {{ old('marital_status', $suppliers->marital_status ?? '') == 'Soltero/a' ? 'selected' : '' }}>Soltero/a</option>
                    <option value="Casado/a" {{ old('marital_status', $suppliers->marital_status ?? '') == 'Casado/a' ? 'selected' : '' }}>Casado/a</option>
                </select>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-6">
            <div class="form-group">
                <label class="form-control-label" for="address">Direccion</label>
                <input type="text" id="address" name="address" class="form-control form-control-alternative"
                placeholder="Ingrese su direccion"
                value="{{ old('address', $suppliers->address)}}">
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
            <i class="fas fa-save"></i>Guardar Proveedor
        </button>
    </div>
</div>
