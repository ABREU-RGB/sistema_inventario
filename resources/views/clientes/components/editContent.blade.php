<div class="row">
    <div class="col-md-12 m-auto">
        <div class="card card-warning shadow-lg">
            <div class="card-header bg-warning">
                <h3 class="card-title text-white"><i class="fas fa-edit mr-2"></i><b>Editar Cliente: {{ $cliente->nombre }} {{ $cliente->apellido }}</b></h3>
                <div class="card-tools">
                    <a href="javascript:void(0)" class="btn btn-tool text-white" onclick="GoTo('{{ route('clientes.index') }}')">
                        <i class="fas fa-arrow-left mr-1"></i>
                        <b>Volver</b>
                    </a>
                </div>
            </div>
            <div class="card-body">
                <form id="editForm" action="{{ route('clientes.update', $id) }}" method="POST">
                    @csrf
                    @method('POST') {{-- El controlador maneja POST/PUT --}}
                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label for="nombre">Nombre <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="fas fa-user"></i></span>
                                </div>
                                <input type="text" class="form-control" id="nombre" name="nombre" value="{{ $cliente->nombre }}" required maxlength="50">
                            </div>
                        </div>
                        <div class="col-md-6 form-group">
                            <label for="apellido">Apellido <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="fas fa-user"></i></span>
                                </div>
                                <input type="text" class="form-control" id="apellido" name="apellido" value="{{ $cliente->apellido }}" required maxlength="50">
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
                                        <option value="V" {{ str_starts_with($cliente->cedula ?? '', 'V') ? 'selected' : '' }}>V</option>
                                        <option value="J" {{ str_starts_with($cliente->cedula ?? '', 'J') ? 'selected' : '' }}>J</option>
                                        <option value="P" {{ str_starts_with($cliente->cedula ?? '', 'P') ? 'selected' : '' }}>P</option>
                                    </select>
                                </div>
                                <input type="text" class="form-control" id="cedula" name="cedula" value="{{ preg_replace('/[^0-9]/','', $cliente->cedula ?? '') }}" placeholder="Ingrese su cédula" required maxlength="9" inputmode="numeric" oninput="this.value=this.value.replace(/\D/g,'').slice(0,9)">
                            </div>
                        </div>
                        <div class="col-md-6 form-group">
                            <label for="telefono">Teléfono <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="fas fa-phone"></i></span>
                                </div>
                                <div style="width:110px;" class="mr-2">
                                    <input list="area_codes_edit" name="codigo_area" id="codigo_area_edit" class="form-control" placeholder="Código" />
                                    <datalist id="area_codes_edit">
                                        <option value="+1">+1</option>
                                        <option value="+34">+34</option>
                                        <option value="+52">+52</option>
                                        <option value="+44">+44</option>
                                        <option value="+58">+58</option>
                                        <option value="+506">+506</option>
                                    </datalist>
                                </div>
                                <input type="text" class="form-control" id="telefono" name="telefono" value="{{ preg_replace('/[^0-9]/','', $cliente->telefono ?? '') }}" placeholder="Ej 0412-1234567" required maxlength="13" inputmode="numeric" oninput="this.value=this.value.replace(/\D/g,'').slice(0,13)">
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
                                <input type="email" class="form-control" id="email" name="email" value="{{ $cliente->email }}">
                            </div>
                        </div>
                        <div class="col-md-6 form-group">
                            <label for="status">Estado <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="fas fa-toggle-on"></i></span>
                                </div>
                                <select name="status" id="status" class="form-control" required>
                                    <option value="activo" {{ $cliente->status === 'activo' ? 'selected' : '' }}>Activo</option>
                                    <option value="inactivo" {{ $cliente->status === 'inactivo' ? 'selected' : '' }}>Inactivo</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="direccion">Dirección (opcional)</label>
                        <textarea class="form-control" id="direccion" name="direccion" rows="3">{{ $cliente->direccion }}</textarea>
                    </div>

                    <div class="form-group text-right">
                        <a href="javascript:void(0)" onclick="GoTo('{{ route('clientes.index') }}')" class="btn btn-danger mr-2">Cancelar</a>
                        <button type="submit" class="btn btn-warning text-white"><i class="fas fa-save mr-1"></i> Guardar Cambios</button>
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
