<div class="row">
    <div class="col-md-12 m-auto">
        <div class="card card-primary shadow-lg">
            <div class="card-header bg-primary">
                <h3 class="card-title"><i class="fas fa-user-plus mr-2"></i><b>Llenar los campos del formulario de Cliente</b></h3>
                <div class="card-tools">
                    <a href="javascript:void(0)" class="btn btn-tool text-white" onclick="GoTo('{{ route('clientes.index') }}')">
                        <i class="fas fa-arrow-left mr-1"></i>
                        <b>Volver</b>
                    </a>
                </div>
            </div>
            <div class="card-body">
                <form id="createForm" action="{{ route('clientes.store') }}" method="POST">
                    @csrf
                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label for="nombre">Nombre <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="fas fa-user"></i></span>
                                </div>
                                <input type="text" class="form-control" id="nombre" name="nombre" placeholder="Nombre" required maxlength="50">
                            </div>
                        </div>
                        <div class="col-md-6 form-group">
                            <label for="apellido">Apellido <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="fas fa-user"></i></span>
                                </div>
                                <input type="text" class="form-control" id="apellido" name="apellido" placeholder="Apellido" required maxlength="50">
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label for="cedula">Cédula <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="fas fa-id-card"></i></span>
                                </div>
                                <div class="input-group-append mr-2">
                                    <select name="cedula_tipo" id="cedula_tipo" class="form-control" required style="border-top-left-radius:4px;border-bottom-left-radius:4px;">
                                        <option value="V" selected>V</option>
                                        <option value="J">J</option>
                                        <option value="P">P</option>
                                    </select>
                                </div>
                                <input type="text" class="form-control" id="cedula" name="cedula" placeholder="Ingrese su cédula" required maxlength="9" inputmode="numeric" oninput="this.value=this.value.replace(/\D/g,'').slice(0,9)">
                            </div>
                        </div>
                        <div class="col-md-6 form-group">
                            <label for="telefono">Teléfono <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="fas fa-phone"></i></span>
                                </div>
                                <div style="width:110px;" class="mr-2">
                                    <input list="area_codes" name="codigo_area" id="codigo_area" class="form-control" placeholder="Código" />
                                    <datalist id="area_codes">
                                        <option value="+1">+1</option>
                                        <option value="+34">+34</option>
                                        <option value="+52">+52</option>
                                        <option value="+44">+44</option>
                                        <option value="+58">+58</option>
                                        <option value="+506">+506</option>
                                    </datalist>
                                </div>
                                <input type="text" class="form-control" id="telefono" name="telefono" placeholder="Ej 0412-1234567" required maxlength="13" inputmode="numeric" oninput="this.value=this.value.replace(/\D/g,'').slice(0,13)">
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label for="email">Email (opcional)</label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                                </div>
                                <input type="email" class="form-control" id="email" name="email" placeholder="correo@ejemplo.com">
                            </div>
                        </div>
                        <div class="col-md-6 form-group">
                            <label for="status">Estado <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="fas fa-toggle-on"></i></span>
                                </div>
                                <select name="status" id="status" class="form-control" required>
                                    <option value="activo" selected>Activo</option>
                                    <option value="inactivo">Inactivo</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="direccion">Dirección (opcional)</label>
                        <textarea class="form-control" id="direccion" name="direccion" rows="3" placeholder="Dirección residencial..."></textarea>
                    </div>

                    <div class="form-group text-right">
                        <a href="javascript:void(0)" onclick="GoTo('{{ route('clientes.index') }}')" class="btn btn-danger mr-2">Cancelar</a>
                        <button type="submit" class="btn btn-primary"><i class="fas fa-save mr-1"></i> Guardar Cliente</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
(function() {
    if (typeof window.GoTo !== 'function') {
        window.GoTo = function(url) {
            window.location.href = url;
        };
    }
})();
</script>
