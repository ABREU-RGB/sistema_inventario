<div class="card card-warning card-outline">
    <div class="card-header">
        <h3 class="card-title">Editar Vehículo</h3>
    </div>
    <!-- /.card-header -->
    <div class="card-body">
        <form class="editForm" action="{{ route('vehiculos.update', $id) }}" method="POST">
            @method('POST')
            @csrf
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="modelo">Modelo</label>
                        <input type="text" class="form-control" id="modelo" name="modelo" value="{{ $vehiculo->modelo }}" required>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="form-group">
                        <label for="marca">Marca</label>
                        <select class="form-control" id="marca" name="marca" required>
                            <option value="">Seleccione una marca</option>
                            @foreach($marcas as $marca)
                                <option value="{{ $marca->id_marca }}" {{ $vehiculo->marca == $marca->id_marca ? 'selected' : '' }}>
                                    {{ $marca->marca }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="form-group">
                        <label for="placa">Placa</label>
                        <input type="text" class="form-control" id="placa" name="placa" value="{{ $vehiculo->placa }}" required>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="form-group">
                        <label for="año">Año</label>
                        <input type="date" class="form-control" id="año" name="año" value="{{ $vehiculo->año }}" required>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="form-group">
                        <label for="kilometraje">Kilometraje</label>
                        <input type="number" class="form-control" id="kilometraje" name="kilometraje" value="{{ $vehiculo->kilometraje }}" required>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="form-group">
                        <label for="color">Color</label>
                        <input type="text" class="form-control" id="color" name="color" value="{{ $vehiculo->color }}" required>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="form-group">
                        <label for="tipo_combustible">Tipo de Combustible</label>
                        <select class="form-control" id="tipo_combustible" name="tipo_combustible" required>
                            <option value="">Seleccione...</option>
                            <option value="gasolina" {{ $vehiculo->tipo_combustible == 'gasolina' ? 'selected' : '' }}>Gasolina</option>
                            <option value="gasoil" {{ $vehiculo->tipo_combustible == 'gasoil' ? 'selected' : '' }}>Gasoil</option>
                        </select>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="form-group">
                        <label>Tipo Motor</label><br>
                        <div class="form-check form-check-inline mt-2">
                            <input class="form-check-input" type="radio" name="tipo_motor" id="motor_electrico" value="electrico" {{ $vehiculo->tipo_motor == 'electrico' ? 'checked' : '' }} required>
                            <label class="form-check-label" for="motor_electrico">Eléctrico</label>
                        </div>
                        <div class="form-check form-check-inline mt-2">
                            <input class="form-check-input" type="radio" name="tipo_motor" id="motor_combustion" value="combustion" {{ $vehiculo->tipo_motor == 'combustion' ? 'checked' : '' }} required>
                            <label class="form-check-label" for="motor_combustion">Combustión</label>
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="form-group">
                        <label for="tipo_transmision">Tipo Transmisión</label>
                        <select class="form-control" id="tipo_transmision" name="tipo_transmision" required>
                            <option value="">Seleccione...</option>
                            <option value="manual" {{ $vehiculo->tipo_transmision == 'manual' ? 'selected' : '' }}>Manual</option>
                            <option value="automatico" {{ $vehiculo->tipo_transmision == 'automatico' ? 'selected' : '' }}>Automático</option>
                        </select>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="form-group">
                        <label for="serial">Serial</label>
                        <input type="text" class="form-control" id="serial" name="serial" value="{{ $vehiculo->serial }}" required>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="form-group">
                        <label for="tipo_vehiculo">Tipo Vehículo</label>
                        <select class="form-control" id="tipo_vehiculo" name="tipo_vehiculo" required>
                            <option value="">Seleccione un tipo</option>
                            @foreach($tipos_vehiculos as $tipo)
                                <option value="{{ $tipo->id_tipo_vehiculo }}" {{ $vehiculo->tipo_vehiculo == $tipo->id_tipo_vehiculo ? 'selected' : '' }}>
                                    {{ $tipo->tipo_vehiculo }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="form-group">
                        <label for="condicion">Condición</label>
                        <input type="text" class="form-control" id="condicion" name="condicion" value="{{ $vehiculo->condicion }}" required>
                    </div>
                </div>

            </div>

            <div class="row mt-3">
                <div class="col-12">
                    <button type="button" class="btn btn-danger" onclick="GoTo('{{ route('vehiculos.index') }}')">Cancelar</button>
                    <button type="submit" class="btn btn-warning float-right text-white">Actualizar Vehículo</button>
                </div>
            </div>
        </form>
    </div>
</div>
