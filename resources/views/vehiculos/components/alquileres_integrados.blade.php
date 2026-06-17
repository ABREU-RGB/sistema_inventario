<div class="row">
    <!-- Historial de Alquileres -->
    <div class="col-md-7">
        <div class="card card-outline card-purple shadow-sm border-purple mb-0">
            <div class="card-header bg-light py-2">
                <h3 class="card-title font-weight-bold text-sm text-dark">
                    <i class="fas fa-history text-purple mr-1"></i> Historial de Alquileres: <b>{{ $vehiculo->modelo }}</b>
                </h3>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover table-striped mb-0 text-center text-sm" style="font-size: 13px;">
                        <thead class="bg-purple text-white">
                            <tr>
                                <th>Cliente / Identidad</th>
                                <th>Teléfono</th>
                                <th>Período</th>
                                <th>Duración</th>
                                <th>Costo</th>
                                <th>Acción</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if($alquileres->isEmpty())
                                <tr>
                                    <td colspan="6" class="text-muted py-4">No hay registros de alquileres para este vehículo.</td>
                                </tr>
                            @else
                                @foreach($alquileres as $alq)
                                    <tr>
                                        <td class="align-middle text-left pl-3">
                                            <b>{{ $alq->nombre_cliente }} {{ $alq->apellido_cliente }}</b>
                                            <br>
                                            <small class="text-muted font-weight-bold"><i class="fas fa-id-card mr-1"></i>C.I.: {{ $alq->cedula_cliente }}</small>
                                        </td>
                                        <td class="align-middle text-xs"><i class="fas fa-phone-alt text-muted mr-1"></i>{{ $alq->telefono_cliente }}</td>
                                        <td class="align-middle">
                                            <span class="text-success text-xs font-weight-bold">{{ \Carbon\Carbon::parse($alq->fecha_inicio)->format('d/m/Y') }}</span>
                                            <br>
                                            <span class="text-danger text-xs font-weight-bold">{{ \Carbon\Carbon::parse($alq->fecha_fin)->format('d/m/Y') }}</span>
                                        </td>
                                        <td class="align-middle">
                                            <span class="badge bg-purple px-2 py-1 shadow-xs text-xs">
                                                {{ $alq->duracion_dias }} {{ $alq->duracion_dias > 1 ? 'Días' : 'Día' }}
                                            </span>
                                        </td>
                                        <td class="align-middle font-weight-bold text-success">
                                            ${{ number_format($alq->costo_alquiler, 2) }}
                                        </td>
                                        <td class="align-middle">
                                            <div class="btn-group">
                                                <!-- Ver detalles -->
                                                <button type="button" class="btn btn-info btn-xs mr-1 shadow-xs" data-toggle="modal" data-target="#verAlquilerModal{{ $alq->id }}" title="Ver Detalles">
                                                    <i class="fas fa-eye text-xs"></i>
                                                </button>

                                                <!-- Editar -->
                                                <button type="button" class="btn btn-warning btn-xs mr-1 shadow-xs" data-toggle="modal" data-target="#editarAlquilerModal{{ $alq->id }}" title="Editar Registro">
                                                    <i class="fas fa-edit text-xs text-white"></i>
                                                </button>

                                                <!-- Eliminar lógico -->
                                                <button type="button" class="btn btn-danger btn-xs shadow-xs" onclick="eliminarAlquilerIntegrado({{ $alq->id }}, {{ $id }})" title="Eliminar Alquiler">
                                                    <i class="fas fa-trash text-xs"></i>
                                                </button>
                                            </div>

                                            <!-- Modal Ver Detalles -->
                                            <div class="modal fade" id="verAlquilerModal{{ $alq->id }}" tabindex="-1" role="dialog" aria-hidden="true">
                                                <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
                                                    <div class="modal-content text-left border-purple">
                                                        <div class="modal-header bg-purple text-white py-2">
                                                            <h5 class="modal-title font-weight-bold text-sm"><i class="fas fa-info-circle mr-1"></i>Detalles del Alquiler</h5>
                                                            <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                                                                <span aria-hidden="true">&times;</span>
                                                            </button>
                                                        </div>
                                                        <div class="modal-body p-0">
                                                            <div class="card card-widget widget-user-2 shadow-sm mb-0">
                                                                <div class="widget-user-header bg-purple py-3">
                                                                    <h4 class="widget-user-username text-white"><b>{{ $alq->nombre_cliente }} {{ $alq->apellido_cliente }}</b></h4>
                                                                    <h5 class="widget-user-desc text-white-50 text-xs">Identificación: {{ $alq->cedula_cliente }}</h5>
                                                                </div>
                                                                <div class="card-footer p-0">
                                                                    <ul class="nav flex-column">
                                                                        <li class="nav-item">
                                                                            <div class="nav-link text-dark py-2">
                                                                                <b><i class="fas fa-phone text-muted mr-2"></i> Teléfono:</b> <span class="float-right badge bg-light border">{{ $alq->telefono_cliente }}</span>
                                                                            </div>
                                                                        </li>
                                                                        <li class="nav-item">
                                                                            <div class="nav-link text-dark py-2">
                                                                                <b><i class="fas fa-calendar-alt text-muted mr-2"></i> Fecha Inicio:</b> <span class="float-right badge bg-success">{{ \Carbon\Carbon::parse($alq->fecha_inicio)->format('d/m/Y') }}</span>
                                                                            </div>
                                                                        </li>
                                                                        <li class="nav-item">
                                                                            <div class="nav-link text-dark py-2">
                                                                                <b><i class="fas fa-calendar-times text-muted mr-2"></i> Fecha Fin:</b> <span class="float-right badge bg-danger">{{ \Carbon\Carbon::parse($alq->fecha_fin)->format('d/m/Y') }}</span>
                                                                            </div>
                                                                        </li>
                                                                        <li class="nav-item">
                                                                            <div class="nav-link text-dark py-2">
                                                                                <b><i class="fas fa-clock text-muted mr-2"></i> Duración Renta:</b> <span class="float-right badge bg-purple font-weight-bold">{{ $alq->duracion_dias }} {{ $alq->duracion_dias > 1 ? 'Días' : 'Día' }}</span>
                                                                            </div>
                                                                        </li>
                                                                        <li class="nav-item">
                                                                            <div class="nav-link text-dark py-2">
                                                                                <b><i class="fas fa-dollar-sign text-muted mr-2"></i> Costo Contable:</b> <span class="float-right badge bg-light border text-success text-bold" style="font-size: 13px;">${{ number_format($alq->costo_alquiler, 2) }}</span>
                                                                            </div>
                                                                        </li>
                                                                        <li class="nav-item">
                                                                            <div class="nav-link text-dark py-2">
                                                                                <b><i class="fas fa-sticky-note text-muted mr-2"></i> Observaciones:</b>
                                                                                <p class="text-muted text-sm mt-1 mb-0 border-top pt-1">{{ $alq->descripcion ?? 'Sin observaciones registradas.' }}</p>
                                                                            </div>
                                                                        </li>
                                                                    </ul>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="modal-footer py-1">
                                                            <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Cerrar</button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Modal Editar Alquiler -->
                                            <div class="modal fade" id="editarAlquilerModal{{ $alq->id }}" tabindex="-1" role="dialog" aria-hidden="true">
                                                <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
                                                    <div class="modal-content text-left border-purple">
                                                        <div class="modal-header bg-warning text-white py-2">
                                                            <h5 class="modal-title font-weight-bold text-sm"><i class="fas fa-edit mr-1"></i>Modificar Alquiler</h5>
                                                            <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                                                                <span aria-hidden="true">&times;</span>
                                                            </button>
                                                        </div>
                                                        <form class="form-alquiler-edicion" action="{{ route('vehiculos.alquileres.update', $alq->id) }}" method="POST">
                                                            @csrf
                                                            <div class="modal-body py-2 px-3">
                                                                <!-- Nombre / Apellido -->
                                                                <div class="row">
                                                                    <div class="col-6 mb-2">
                                                                        <label class="text-xs text-muted mb-0 font-weight-bold">Nombre Cliente <span class="text-danger">*</span></label>
                                                                        <input type="text" name="nombre_cliente" class="form-control form-control-sm border-purple" value="{{ $alq->nombre_cliente }}" required>
                                                                    </div>
                                                                    <div class="col-6 mb-2">
                                                                        <label class="text-xs text-muted mb-0 font-weight-bold">Apellido Cliente <span class="text-danger">*</span></label>
                                                                        <input type="text" name="apellido_cliente" class="form-control form-control-sm border-purple" value="{{ $alq->apellido_cliente }}" required>
                                                                    </div>
                                                                </div>

                                                                <!-- Cédula / Teléfono -->
                                                                <div class="row">
                                                                    <div class="col-6 mb-2">
                                                                        <label class="text-xs text-muted mb-0 font-weight-bold">Cédula Identidad <span class="text-danger">*</span></label>
                                                                        <input type="text" name="cedula_cliente" class="form-control form-control-sm border-purple" value="{{ $alq->cedula_cliente }}" required>
                                                                    </div>
                                                                    <div class="col-6 mb-2">
                                                                        <label class="text-xs text-muted mb-0 font-weight-bold">Nro. Teléfono <span class="text-danger">*</span></label>
                                                                        <input type="text" name="telefono_cliente" class="form-control form-control-sm border-purple" value="{{ $alq->telefono_cliente }}" required>
                                                                    </div>
                                                                </div>

                                                                <!-- Fechas -->
                                                                <div class="row">
                                                                    <div class="col-6 mb-2">
                                                                        <label class="text-xs text-muted mb-0 font-weight-bold">Inicio <span class="text-danger">*</span></label>
                                                                        <input type="date" name="fecha_inicio" id="fecha_inicio_edit_{{ $alq->id }}" class="form-control form-control-sm border-purple" value="{{ $alq->fecha_inicio }}" required>
                                                                    </div>
                                                                    <div class="col-6 mb-2">
                                                                        <label class="text-xs text-muted mb-0 font-weight-bold">Fin <span class="text-danger">*</span></label>
                                                                        <input type="date" name="fecha_fin" id="fecha_fin_edit_{{ $alq->id }}" class="form-control form-control-sm border-purple" value="{{ $alq->fecha_fin }}" required>
                                                                    </div>
                                                                </div>

                                                                <!-- Duración y Costo -->
                                                                <div class="row">
                                                                    <div class="col-6 mb-2">
                                                                        <label class="text-xs text-muted mb-0 font-weight-bold">Duración</label>
                                                                        <input type="text" id="duracion_edit_{{ $alq->id }}" class="form-control form-control-sm bg-light text-purple font-weight-bold border-purple" readonly value="{{ $alq->duracion_dias }} {{ $alq->duracion_dias > 1 ? 'Días' : 'Día' }}">
                                                                    </div>
                                                                    <div class="col-6 mb-2">
                                                                        <label class="text-xs text-muted mb-0 font-weight-bold">Costo Alquiler ($) <span class="text-danger">*</span></label>
                                                                        <input type="number" name="costo_alquiler" step="0.01" min="0" class="form-control form-control-sm text-success font-weight-bold border-purple" value="{{ $alq->costo_alquiler }}" required>
                                                                    </div>
                                                                </div>

                                                                <!-- Observaciones -->
                                                                <div class="form-group mb-0">
                                                                    <label class="text-xs text-muted mb-0 font-weight-bold">Notas / Observaciones</label>
                                                                    <textarea name="descripcion" rows="1" class="form-control form-control-sm border-purple" placeholder="Modificaciones al término de la renta...">{{ $alq->descripcion }}</textarea>
                                                                </div>
                                                            </div>
                                                            <div class="modal-footer py-2 d-flex justify-content-end border-0 bg-light">
                                                                <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Cancelar</button>
                                                                <button type="submit" class="btn btn-purple btn-sm font-weight-bold shadow-xs">Guardar Cambios</button>
                                                            </div>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>

                                            <script>
                                                // Dynamic days calculation inside edit modal
                                                $('#fecha_inicio_edit_{{ $alq->id }}, #fecha_fin_edit_{{ $alq->id }}').on('change', function() {
                                                    let start = $('#fecha_inicio_edit_{{ $alq->id }}').val();
                                                    let end = $('#fecha_fin_edit_{{ $alq->id }}').val();
                                                    if(start && end) {
                                                        let startDate = new Date(start);
                                                        let endDate = new Date(end);
                                                        let diffTime = endDate - startDate;
                                                        let diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));
                                                        if(endDate < startDate) {
                                                            $('#duracion_edit_{{ $alq->id }}').val('Error');
                                                        } else {
                                                            let finalDays = diffDays <= 0 ? 1 : diffDays;
                                                            $('#duracion_edit_{{ $alq->id }}').val(finalDays + (finalDays > 1 ? ' Días' : ' Día'));
                                                        }
                                                    }
                                                });
                                            </script>
                                        </td>
                                    </tr>
                                @endforeach
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Registrar Nuevo Alquiler -->
    <div class="col-md-5">
        <div class="card card-outline card-purple shadow-sm border-purple mb-0">
            <div class="card-header bg-light py-2">
                <h3 class="card-title font-weight-bold text-sm text-dark">
                    <i class="fas fa-key text-purple mr-1"></i> Registrar Alquiler Directo
                </h3>
            </div>
            <form id="form-alquiler-integrado" action="{{ route('vehiculos.alquileres.store', $id) }}" method="POST">
                @csrf
                <div class="card-body py-2 px-3">
                    <!-- Selección de Vehículo Agrupado -->
                    <div class="form-group mb-2">
                        <label class="text-xs text-muted mb-0 font-weight-bold">Vehículo a Rentar <span class="text-danger">*</span></label>
                        <select name="vehiculo_id" class="form-control form-control-sm border-purple font-weight-bold text-purple" required>
                            @foreach($disponibles as $marcaModelo => $unidades)
                                <optgroup label="{{ $marcaModelo }}">
                                    @foreach($unidades as $u)
                                        <option value="{{ $u->id_vehiculo }}" {{ $u->id_vehiculo == $id ? 'selected' : '' }}>
                                            Placa: {{ $u->placa }}
                                        </option>
                                    @endforeach
                                </optgroup>
                            @endforeach
                        </select>
                    </div>

                    <!-- Cliente: Nombre y Apellido -->
                    <div class="row">
                        <div class="col-6 mb-2">
                            <div class="form-group mb-0">
                                <label class="text-xs text-muted mb-0 font-weight-bold">Nombre Cliente <span class="text-danger">*</span></label>
                                <input type="text" name="nombre_cliente" class="form-control form-control-sm border-purple" placeholder="Nombre" required>
                            </div>
                        </div>
                        <div class="col-6 mb-2">
                            <div class="form-group mb-0">
                                <label class="text-xs text-muted mb-0 font-weight-bold">Apellido Cliente <span class="text-danger">*</span></label>
                                <input type="text" name="apellido_cliente" class="form-control form-control-sm border-purple" placeholder="Apellido" required>
                            </div>
                        </div>
                    </div>

                    <!-- Identidad y Teléfono -->
                    <div class="row">
                        <div class="col-6 mb-2">
                            <div class="form-group mb-0">
                                <label class="text-xs text-muted mb-0 font-weight-bold">Cédula Identidad <span class="text-danger">*</span></label>
                                <input type="text" name="cedula_cliente" class="form-control form-control-sm border-purple" placeholder="Cédula / DNI" required>
                            </div>
                        </div>
                        <div class="col-6 mb-2">
                            <div class="form-group mb-0">
                                <label class="text-xs text-muted mb-0 font-weight-bold">Nro. Teléfono <span class="text-danger">*</span></label>
                                <input type="text" name="telefono_cliente" class="form-control form-control-sm border-purple" placeholder="Teléfono" required>
                            </div>
                        </div>
                    </div>

                    <!-- Fechas -->
                    <div class="row">
                        <div class="col-6 mb-2">
                            <div class="form-group mb-0">
                                <label class="text-xs text-muted mb-0 font-weight-bold">Inicio <span class="text-danger">*</span></label>
                                <input type="date" name="fecha_inicio" id="fecha_inicio_int" class="form-control form-control-sm border-purple" min="{{ date('Y-m-d') }}" required>
                            </div>
                        </div>
                        <div class="col-6 mb-2">
                            <div class="form-group mb-0">
                                <label class="text-xs text-muted mb-0 font-weight-bold">Fin <span class="text-danger">*</span></label>
                                <input type="date" name="fecha_fin" id="fecha_fin_int" class="form-control form-control-sm border-purple" required>
                            </div>
                        </div>
                    </div>

                    <!-- Duración y Costo -->
                    <div class="row">
                        <div class="col-6 mb-2">
                            <div class="form-group mb-0">
                                <label class="text-xs text-muted mb-0 font-weight-bold">Duración</label>
                                <input type="text" id="duracion_calc_int" class="form-control form-control-sm bg-light text-purple font-weight-bold border-purple" readonly value="0 Días">
                            </div>
                        </div>
                        <div class="col-6 mb-2">
                            <div class="form-group mb-0">
                                <label class="text-xs text-muted mb-0 font-weight-bold">Costo Alquiler ($) <span class="text-danger">*</span></label>
                                <input type="number" name="costo_alquiler" step="0.01" min="0" class="form-control form-control-sm text-success font-weight-bold border-purple" placeholder="0.00" required>
                            </div>
                        </div>
                    </div>

                    <!-- Observaciones -->
                    <div class="form-group mb-2">
                        <label class="text-xs text-muted mb-0 font-weight-bold">Notas / Observaciones</label>
                        <textarea name="descripcion" rows="1" class="form-control form-control-sm border-purple" placeholder="Observaciones adicionales del alquiler..."></textarea>
                    </div>
                </div>

                <div class="card-footer bg-light py-2 px-3 d-flex justify-content-end border-0">
                    <button type="submit" class="btn btn-purple btn-sm font-weight-bold shadow-xs">
                        <i class="fas fa-check-circle mr-1"></i> Confirmar Renta
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    // Dynamic days calculations for integrated form
    $('#fecha_inicio_int, #fecha_fin_int').on('change', function() {
        let start = $('#fecha_inicio_int').val();
        let end = $('#fecha_fin_int').val();

        // Ajustar min de fecha_fin basado en fecha_inicio
        if(start) {
            let sd = new Date(start);
            sd.setDate(sd.getDate() + 1);
            const y = sd.getFullYear();
            const m = String(sd.getMonth() + 1).padStart(2, '0');
            const d = String(sd.getDate()).padStart(2, '0');
            const minStr = `${y}-${m}-${d}`;
            $('#fecha_fin_int').attr('min', minStr);
            if($('#fecha_fin_int').val() && $('#fecha_fin_int').val() < minStr) {
                $('#fecha_fin_int').val(minStr);
            }
        }

        if(start && end) {
            let startDate = new Date(start);
            let endDate = new Date(end);
            let diffTime = endDate - startDate;
            let diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));
            if(endDate < startDate) {
                $('#duracion_calc_int').val('Error');
            } else {
                let finalDays = diffDays <= 0 ? 1 : diffDays;
                $('#duracion_calc_int').val(finalDays + (finalDays > 1 ? ' Días' : ' Día'));
            }
        }
    });

    // Al cargar, si fecha_inicio tiene valor, inicializamos min de fecha_fin
    $(function() {
        const start = $('#fecha_inicio_int').val();
        if(start) {
            let sd = new Date(start);
            sd.setDate(sd.getDate() + 1);
            const y = sd.getFullYear();
            const m = String(sd.getMonth() + 1).padStart(2, '0');
            const d = String(sd.getDate()).padStart(2, '0');
            const minStr = `${y}-${m}-${d}`;
            $('#fecha_fin_int').attr('min', minStr);
            if($('#fecha_fin_int').val() && $('#fecha_fin_int').val() < minStr) {
                $('#fecha_fin_int').val(minStr);
            }
        } else {
            // Si no hay inicio, por defecto min es mañana
            let sd = new Date();
            sd.setDate(sd.getDate() + 1);
            const y = sd.getFullYear();
            const m = String(sd.getMonth() + 1).padStart(2, '0');
            const d = String(sd.getDate()).padStart(2, '0');
            const minStr = `${y}-${m}-${d}`;
            $('#fecha_fin_int').attr('min', minStr);
        }
    });

    // Integrated form submission (for creating rentals)
    $('#form-alquiler-integrado').on('submit', function(e) {
        e.preventDefault();
        let $form = $(this);
        let formData = new FormData(this);
        let csrf = $('meta[name="csrf-token"]').attr('content');

        $.ajax({
            url: $form.attr('action'),
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': csrf,
                'Accept': 'application/json'
            }
        }).done(function(resp) {
            if(typeof Swal !== 'undefined') {
                Swal.fire({
                    icon: 'success',
                    title: 'Renta Registrada',
                    text: resp.message || 'Alquiler guardado con éxito.',
                    timer: 2000,
                    showConfirmButton: false
                });
            }
            // Reload the integrated section
            cargarAlquileresDelVehiculo({{ $id }}, "{{ $vehiculo->modelo }}", "{{ $vehiculo->placa }}");
            // Reload main vehicles list/table to update inventory count badges
            if(typeof reloadVehiculosTable === 'function') {
                reloadVehiculosTable();
            }
        }).fail(function(xhr) {
            let msg = 'Error al registrar alquiler.';
            if (xhr && xhr.responseJSON && xhr.responseJSON.message) msg = xhr.responseJSON.message;
            if(typeof Swal !== 'undefined') {
                Swal.fire({ icon: 'error', title: 'Error', text: msg });
            } else {
                alert(msg);
            }
        });
    });

    // AJAX form submission for editing rentals
    $('.form-alquiler-edicion').on('submit', function(e) {
        e.preventDefault();
        let $form = $(this);
        let formData = new FormData(this);
        let csrf = $('meta[name="csrf-token"]').attr('content');
        let modal = $form.closest('.modal');

        $.ajax({
            url: $form.attr('action'),
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': csrf,
                'Accept': 'application/json'
            }
        }).done(function(resp) {
            // Close the active modal cleanly
            modal.modal('hide');
            
            // Wait for modal animation to end
            setTimeout(() => {
                if(typeof Swal !== 'undefined') {
                    Swal.fire({
                        icon: 'success',
                        title: 'Alquiler Actualizado',
                        text: resp.message || 'Registro modificado con éxito.',
                        timer: 1500,
                        showConfirmButton: false
                    });
                }
                cargarAlquileresDelVehiculo({{ $id }}, "{{ $vehiculo->modelo }}", "{{ $vehiculo->placa }}");
            }, 300);
        }).fail(function(xhr) {
            let msg = 'Error al actualizar alquiler.';
            if (xhr && xhr.responseJSON && xhr.responseJSON.message) msg = xhr.responseJSON.message;
            if(typeof Swal !== 'undefined') {
                Swal.fire({ icon: 'error', title: 'Error', text: msg });
            } else {
                alert(msg);
            }
        });
    });

    function eliminarAlquilerIntegrado(alquilerId, vehiculoId) {
        if(typeof Swal !== 'undefined') {
            Swal.fire({
                title: '¿Desea eliminar este alquiler?',
                text: "Esta acción lo eliminará de la vista en tiempo real (eliminado lógico en base de datos).",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Sí, eliminar',
                cancelButtonText: 'Cancelar'
            }).then((result) => {
                if (result.isConfirmed) {
                    let csrf = $('meta[name="csrf-token"]').attr('content');
                    $.ajax({
                        url: `/alquileres/${alquilerId}`,
                        method: 'DELETE',
                        headers: {
                            'X-CSRF-TOKEN': csrf,
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    }).done(function(resp) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Eliminado',
                            text: resp.message || 'Alquiler eliminado.',
                            timer: 1500,
                            showConfirmButton: false
                        });
                        cargarAlquileresDelVehiculo(vehiculoId, "{{ $vehiculo->modelo }}", "{{ $vehiculo->placa }}");
                        if(typeof reloadVehiculosTable === 'function') {
                            reloadVehiculosTable();
                        }
                    }).fail(function() {
                        Swal.fire('Error', 'No se pudo eliminar el alquiler.', 'error');
                    });
                }
            });
        }
    }
</script>
