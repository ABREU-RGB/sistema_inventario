<div class="card card-primary card-outline">
    <div class="card-header">
        <h3 class="card-title">Registrar Nuevo Vehículo</h3>
    </div>
    <!-- /.card-header -->
    <div class="card-body">
        <form class="createForm" action="{{ route('vehiculos.store') }}" method="POST">
            @csrf
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="modelo">Modelo</label>
                        <input type="text" class="form-control" id="modelo" name="modelo" required>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="form-group">
                        <label for="marca">Marca</label>
                        <select class="form-control" id="marca" name="marca" required>
                            <option value="">Seleccione una marca</option>
                            @foreach($marcas as $marca)
                                <option value="{{ $marca->id_marca }}">{{ $marca->marca }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="form-group">
                        <label for="placa">Placa</label>
                        <input type="text" class="form-control" id="placa" name="placa" required>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="form-group">
                        <label for="año">Año</label>
                        <input type="date" class="form-control" id="año" name="año" required>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="form-group">
                        <label for="kilometraje">Kilometraje</label>
                        <input type="number" class="form-control" id="kilometraje" name="kilometraje" required>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="form-group">
                        <label for="color">Color</label>
                        <input type="text" class="form-control" id="color" name="color" required>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="form-group">
                        <label for="tipo_combustible">Tipo de Combustible</label>
                        <select class="form-control" id="tipo_combustible" name="tipo_combustible" required>
                            <option value="">Seleccione...</option>
                            <option value="gasolina">Gasolina</option>
                            <option value="gasoil">Gasoil</option>
                        </select>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="form-group">
                        <label>Tipo Motor</label><br>
                        <div class="form-check form-check-inline mt-2">
                            <input class="form-check-input" type="radio" name="tipo_motor" id="motor_electrico" value="electrico" required>
                            <label class="form-check-label" for="motor_electrico">Eléctrico</label>
                        </div>
                        <div class="form-check form-check-inline mt-2">
                            <input class="form-check-input" type="radio" name="tipo_motor" id="motor_combustion" value="combustion" required>
                            <label class="form-check-label" for="motor_combustion">Combustión</label>
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="form-group">
                        <label for="tipo_transmision">Tipo Transmisión</label>
                        <select class="form-control" id="tipo_transmision" name="tipo_transmision" required>
                            <option value="">Seleccione...</option>
                            <option value="manual">Manual</option>
                            <option value="automatico">Automático</option>
                        </select>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="form-group">
                        <label for="serial">Serial</label>
                        <input type="text" class="form-control" id="serial" name="serial" required>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="form-group">
                        <label for="tipo_vehiculo">Tipo Vehículo</label>
                        <select class="form-control" id="tipo_vehiculo" name="tipo_vehiculo" required>
                            <option value="">Seleccione un tipo</option>
                            @foreach($tipos_vehiculos as $tipo)
                                <option value="{{ $tipo->id_tipo_vehiculo }}">{{ $tipo->tipo_vehiculo }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="form-group">
                        <label for="condicion">Condición</label>
                        <input type="text" class="form-control" id="condicion" name="condicion" required>
                    </div>
                </div>

                <!-- Campo oculto para status, por defecto activo (1) -->
                <input type="hidden" name="status" value="1">
            </div>

            <div class="row mt-3">
                <div class="col-12">
                    <button type="button" class="btn btn-danger" onclick="GoTo('{{ route('vehiculos.index') }}')">Cancelar</button>
                    <button type="submit" class="btn btn-primary float-right">Guardar Vehículo</button>
                </div>
            </div>
        </form>
    </div>
</div>
