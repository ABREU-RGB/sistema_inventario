<div class="modal fade" id="createModal" tabindex="-1" role="dialog" aria-labelledby="createModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="createModalLabel"><i class="fas fa-user-plus mr-2"></i>Registrar Nuevo Cliente</h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="createForm" action="{{ route('clientes.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label for="modal_nombre">Nombre <span class="text-danger">*</span></label>
                            <input type="text" name="nombre" id="modal_nombre" class="form-control" placeholder="Nombre" required maxlength="50">
                        </div>
                        <div class="col-md-6 form-group">
                            <label for="modal_apellido">Apellido <span class="text-danger">*</span></label>
                            <input type="text" name="apellido" id="modal_apellido" class="form-control" placeholder="Apellido" required maxlength="50">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label for="modal_cedula">Cédula <span class="text-danger">*</span></label>
                            <div class="row">
                                <div class="col-3">
                                    <select name="cedula_tipo" id="modal_cedula_tipo" class="form-control" required>
                                        <option value="V" selected>V</option>
                                        <option value="J">J</option>
                                        <option value="P">P</option>
                                    </select>
                                </div>
                                <div class="col-9">
                                    <input type="text" name="cedula" id="modal_cedula" class="form-control" placeholder="Ingrese su cédula" required maxlength="9" inputmode="numeric" oninput="this.value=this.value.replace(/\D/g,'').slice(0,9)">
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 form-group">
                            <label for="modal_telefono">Teléfono <span class="text-danger">*</span></label>
                            <div class="row">
                                <div class="col-4">
                                    <input list="area_codes_modal" name="codigo_area" id="modal_codigo_area" class="form-control" placeholder="Código" />
                                    <datalist id="area_codes_modal">
                                        <option value="+1">+1</option>
                                        <option value="+34">+34</option>
                                        <option value="+52">+52</option>
                                        <option value="+44">+44</option>
                                        <option value="+58">+58</option>
                                        <option value="+506">+506</option>
                                    </datalist>
                                </div>
                                <div class="col-8">
                                    <input type="text" name="telefono" id="modal_telefono" class="form-control" placeholder="Ej 0412-1234567" required maxlength="13" inputmode="numeric" oninput="this.value=this.value.replace(/\D/g,'').slice(0,13)">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label for="modal_email">Email <span class="text-danger">*</span></label>
                            <input type="email" name="email" id="modal_email" class="form-control" placeholder="correo@ejemplo.com" required>
                        </div>
                        <div class="col-md-6 form-group">
                            <label for="modal_status">Estado <span class="text-danger">*</span></label>
                            <select name="status" id="modal_status" class="form-control" required>
                                <option value="activo" selected>Activo</option>
                                <option value="inactivo">Inactivo</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="modal_direccion">Dirección <span class="text-danger">*</span></label>
                        <textarea name="direccion" id="modal_direccion" class="form-control" rows="3" placeholder="Dirección residencial..." required></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary"><i class="fas fa-save mr-1"></i> Guardar Cliente</button>
                </div>
            </form>
        </div>
    </div>
</div>
