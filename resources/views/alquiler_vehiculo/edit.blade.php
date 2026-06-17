<div class="card card-outline card-warning shadow">
    <div class="card-header">
        <h3 class="card-title"><b>Modificar Registro de Alquiler #{{ $data->id_alquiler_vehiculo }}</b></h3>
    </div>

    <form action="{{ route('alquiler_vehiculo.update', $data->id_alquiler_vehiculo) }}" method="POST" id="editForm" novalidate>
        @csrf
        <input type="hidden" name="subtotal" value="{{ number_format($data->subtotal, 2, '.', '') }}">
        <input type="hidden" name="iva" value="{{ number_format($data->iva, 2, '.', '') }}">
        <input type="hidden" name="total" value="{{ number_format($data->total, 2, '.', '') }}">

        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group position-relative">
                        <label for="id_cliente">Cliente <span class="text-danger">*</span></label>
                        @php $clienteActual = $clientes->firstWhere('id', $data->usuario_id); @endphp
                        <input type="text" class="form-control busqueda-estudiante" 
                               placeholder="Escriba para buscar o haga clic para ver recientes..." 
                               autocomplete="off" 
                               data-url="{{ route('alquiler_vehiculo.buscarClientes') }}" 
                               value="{{ $clienteActual ? $clienteActual->name : '' }}" required>
                        <input type="hidden" name="id_cliente" class="id-estudiante-oculto" value="{{ $data->usuario_id }}" required>
                        <div class="res-busqueda shadow border rounded bg-white w-100" style="display:none; position:absolute; z-index:1000;"></div>
                    </div>

                    <div class="form-group">
                        <label for="fecha_fin">Fecha de devolución <span class="text-danger">*</span></label>
                        <input type="date" class="form-control" 
                               id="fecha_fin" name="fecha_fin" required 
                               min="{{ date('Y-m-d', strtotime('+1 day')) }}" value="{{ $data->fecha_fin }}">
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="form-group">
                        <label for="fecha_inicio">Fecha de retiro <span class="text-danger">*</span></label>
                        <input type="date" class="form-control" 
                               id="fecha_inicio" name="fecha_inicio" required 
                               min="{{ date('Y-m-d') }}" value="{{ $data->fecha_inicio }}">
                    </div>

                    <div class="form-group">
                        <label for="descripcion">Observaciones (Opcional)</label>
                        <textarea class="form-control" 
                                  id="descripcion" name="descripcion" rows="3" maxlength="100" 
                                  placeholder="Notas adicionales sobre el préstamo...">{{ old('descripcion', $data->descripcion) }}</textarea>
                    </div>
                </div>
            </div>

            <div class="card mt-4 shadow-sm" style="background-color: #eaf4fc; border: 1px solid #b6d4fe;">
                <div class="card-header border-bottom-0">
                    <div class="d-flex justify-content-between align-items-center">
                        <h3 class="card-title mb-0" style="color: #000; font-weight: bold;">
                            <i class="fas fa-car text-primary mr-2"></i> Vehículos solicitados
                        </h3>
                        <button type="button" class="btn btn-primary btn-sm shadow-sm" id="agregar-vehiculo">
                            <i class="fas fa-plus"></i> Añadir otra fila
                        </button>
                    </div>
                </div>
                <div class="card-body py-2">
                    <div id="vehiculos-container">
                        @foreach ($detalleAlquiler as $i => $detalle)
                            <div class="row vehiculo-item mb-2 pb-2 border-bottom border-white align-items-end">
                                <div class="col-md-4 position-relative">
                                    <div class="form-group mb-0">
                                        <label style="color: #000;">Vehículo</label>
                                        <input type="text" class="form-control busqueda-vehiculo border-primary" 
                                               placeholder="Buscar vehículo disponible..." 
                                               autocomplete="off" 
                                               data-url="{{ route('alquiler_vehiculo.buscarVehiculos') }}" 
                                               value="{{ $detalle->modelo ?? '' }} - {{ $detalle->placa ?? '' }} - {{ $detalle->color ?? '' }}" required>
                                        <input type="hidden" name="vehiculos[{{ $i }}][id_vehiculo]" class="id-vehiculo-oculto" value="{{ $detalle->id_vehiculo }}" required>
                                        <input type="hidden" name="vehiculos[{{ $i }}][precio_por_hora]" class="precio_por_hora_oculto" value="{{ number_format($detalle->precio_por_hora ?? 0, 2, '.', '') }}">
                                        <input type="hidden" name="vehiculos[{{ $i }}][subtotal_vehiculo]" value="{{ number_format($detalle->subtotal_vehiculo ?? 0, 2, '.', '') }}">
                                        <input type="hidden" name="vehiculos[{{ $i }}][iva_vehiculo]" value="{{ number_format($detalle->iva_vehiculo ?? 0, 2, '.', '') }}">
                                        <input type="hidden" name="vehiculos[{{ $i }}][total_vehiculo]" value="{{ number_format($detalle->total_vehiculo ?? 0, 2, '.', '') }}">
                                        <div class="res-busqueda shadow border rounded bg-white w-100" style="display:none; position:absolute; z-index:1000;"></div>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group mb-0">
                                        <label style="color: #000;">Precio / Hora</label>
                                        <input type="text" class="form-control form-control-sm precio-por-hora border-primary" readonly value="{{ number_format($detalle->precio_por_hora ?? 0, 2) }}">
                                    </div>
                                </div>
                                <div class="col-md-1">
                                    <div class="form-group mb-0">
                                        <label style="color: #000;">Horas</label>
                                        <input type="number" class="form-control form-control-sm horas-vehiculo border-primary" name="vehiculos[{{ $i }}][horas]" min="1" value="{{ $detalle->horas ?? 1 }}" required>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group mb-0">
                                        <label style="color: #000;">Subtotal</label>
                                        <input type="text" class="form-control form-control-sm subtotal-vehiculo border-primary" readonly value="{{ number_format($detalle->subtotal_vehiculo ?? 0, 2) }}">
                                    </div>
                                </div>
                                <div class="col-md-1">
                                    <div class="form-group mb-0">
                                        <label style="color: #000;">IVA</label>
                                        <input type="text" class="form-control form-control-sm iva-vehiculo border-primary" readonly value="{{ number_format($detalle->iva_vehiculo ?? 0, 2) }}">
                                    </div>
                                </div>
                                <div class="col-md-1">
                                    <div class="form-group mb-0">
                                        <label style="color: #000;">Total</label>
                                        <input type="text" class="form-control form-control-sm total-vehiculo border-primary" readonly value="{{ number_format($detalle->total_vehiculo ?? 0, 2) }}">
                                    </div>
                                </div>
                                <div class="col-md-1 d-flex align-items-end">
                                    <button type="button" class="btn btn-danger btn-sm p-1 d-flex align-items-center justify-content-center btn-eliminar-vehiculo shadow-sm" style="width:38px;height:38px;">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="row mt-3">
                <div class="col-md-6"></div>
                <div class="col-md-6">
                    <div class="card shadow-sm border-primary">
                        <div class="card-body p-3">
                            <div class="d-flex flex-column align-items-start mb-2">
                                <div class="w-100 mb-2 text-right">
                                    <span class="font-weight-bold">Subtotal general:</span>
                                    <span id="subtotal-general" class="font-weight-bold ml-2">{{ number_format($data->subtotal, 2) }}</span>
                                </div>
                                <div class="w-100 mb-2 text-right">
                                    <span class="font-weight-bold">IVA general (16%):</span>
                                    <span id="iva-general" class="font-weight-bold ml-2">{{ number_format($data->iva, 2) }}</span>
                                </div>
                                <div class="w-100 pt-2 border-top text-right">
                                    <span class="font-weight-bold">Total general:</span>
                                    <span id="total-general" class="font-weight-bold ml-2">{{ number_format($data->total, 2) }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card-footer text-right bg-light">
            <button type="button" class="btn btn-danger shadow-sm" onclick="window.solicitarUrl('{{ route('alquiler_vehiculo.index') }}')">
                <i class="fas fa-times"></i> Cancelar
            </button>
            <button type="submit" class="btn btn-primary shadow-sm">
                <i class="fas fa-save"></i> Guardar cambios
            </button>
        </div>
    </form>
</div>

<script>
window.routeAlquilerVehiculoIndex = "{{ route('alquiler_vehiculo.index') }}";

window.inicializarFormularioAlquilerEdicion = function() {
    const $form = $('#editForm');
    if (!$form.length) return;

    let contadorVehiculos = 0;
    $form.find('input.id-vehiculo-oculto').each(function() {
        const match = $(this).attr('name').match(/vehiculos\[(\d+)\]/);
        if (match) {
            const idx = parseInt(match[1], 10);
            if (idx > contadorVehiculos) contadorVehiculos = idx;
        }
    });

    window.actualizarBotonesEliminarVehiculo();
    window.actualizarTotalesGenerales();

    $('#agregar-vehiculo').off('click').on('click', function() {
        contadorVehiculos++;
        const urlBusqueda = $('.busqueda-vehiculo').first().attr('data-url');

        const html = `
            <div class="row vehiculo-item mb-2 pb-2 border-bottom border-white align-items-end">
                <div class="col-md-4 position-relative">
                    <div class="form-group mb-0">
                        <label style="color: #000;">Vehículo</label>
                        <input type="text" class="form-control busqueda-vehiculo border-primary" 
                               placeholder="Buscar vehículo disponible..." 
                               autocomplete="off" data-url="${urlBusqueda}" required>
                        <input type="hidden" name="vehiculos[${contadorVehiculos}][id_vehiculo]" class="id-vehiculo-oculto" required>
                        <input type="hidden" name="vehiculos[${contadorVehiculos}][precio_por_hora]" class="precio_por_hora_oculto" value="0">
                        <input type="hidden" name="vehiculos[${contadorVehiculos}][subtotal_vehiculo]" value="0">
                        <input type="hidden" name="vehiculos[${contadorVehiculos}][iva_vehiculo]" value="0">
                        <input type="hidden" name="vehiculos[${contadorVehiculos}][total_vehiculo]" value="0">
                        <div class="res-busqueda shadow border rounded bg-white w-100" style="display:none; position:absolute; z-index:1000;"></div>
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="form-group mb-0">
                        <label style="color: #000;">Precio / Hora</label>
                        <input type="text" class="form-control form-control-sm precio-por-hora border-primary" readonly value="0.00">
                    </div>
                </div>
                <div class="col-md-1">
                    <div class="form-group mb-0">
                        <label style="color: #000;">Horas</label>
                        <input type="number" class="form-control form-control-sm horas-vehiculo border-primary" name="vehiculos[${contadorVehiculos}][horas]" min="1" value="1" required>
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="form-group mb-0">
                        <label style="color: #000;">Subtotal</label>
                        <input type="text" class="form-control form-control-sm subtotal-vehiculo border-primary" readonly value="0.00">
                    </div>
                </div>
                <div class="col-md-1">
                    <div class="form-group mb-0">
                        <label style="color: #000;">IVA</label>
                        <input type="text" class="form-control form-control-sm iva-vehiculo border-primary" readonly value="0.00">
                    </div>
                </div>
                <div class="col-md-1">
                    <div class="form-group mb-0">
                        <label style="color: #000;">Total</label>
                        <input type="text" class="form-control form-control-sm total-vehiculo border-primary" readonly value="0.00">
                    </div>
                </div>
                <div class="col-md-1 d-flex align-items-end">
                    <button type="button" class="btn btn-danger btn-sm p-1 d-flex align-items-center justify-content-center btn-eliminar-vehiculo shadow-sm" style="width:38px;height:38px;">
                        <i class="fas fa-trash"></i>
                    </button>
                </div>
            </div>`;

        $('#vehiculos-container').append(html);
        window.actualizarBotonesEliminarVehiculo();
        window.activarAutocompletado('.busqueda-vehiculo');
    });

    $(document).off('click', '.btn-eliminar-vehiculo').on('click', '.btn-eliminar-vehiculo', function() {
        if ($('.vehiculo-item').length > 1) {
            $(this).closest('.vehiculo-item').remove();
            window.actualizarBotonesEliminarVehiculo();
            window.actualizarTotalesGenerales();
        }
    });

    $(document).off('input', '.horas-vehiculo').on('input', '.horas-vehiculo', function() {
        const $fila = $(this).closest('.vehiculo-item');
        window.recalcularFilaVehiculo($fila);
    });

    window.activarAutocompletado('.busqueda-estudiante');
    window.activarAutocompletado('.busqueda-vehiculo');
};

window.recalcularFilaVehiculo = function($fila) {
    const precio = parseFloat($fila.find('.precio_por_hora_oculto').val() || 0);
    const horas = parseFloat($fila.find('.horas-vehiculo').val() || 0);
    const subtotal = parseFloat((precio * horas).toFixed(2));
    const iva = parseFloat((subtotal * 0.16).toFixed(2));
    const total = parseFloat((subtotal + iva).toFixed(2));

    $fila.find('.subtotal-vehiculo').val(subtotal.toFixed(2));
    $fila.find('.iva-vehiculo').val(iva.toFixed(2));
    $fila.find('.total-vehiculo').val(total.toFixed(2));
    $fila.find('input[name$="[subtotal_vehiculo]"]').val(subtotal);
    $fila.find('input[name$="[iva_vehiculo]"]').val(iva);
    $fila.find('input[name$="[total_vehiculo]"]').val(total);

    window.actualizarTotalesGenerales();
};

window.actualizarTotalesGenerales = function() {
    let subtotal = 0;
    let iva = 0;
    let total = 0;

    $('.vehiculo-item').each(function() {
        subtotal += parseFloat($(this).find('input[name$="[subtotal_vehiculo]"]').val() || 0);
        iva += parseFloat($(this).find('input[name$="[iva_vehiculo]"]').val() || 0);
        total += parseFloat($(this).find('input[name$="[total_vehiculo]"]').val() || 0);
    });

    $('input[name="subtotal"]').val(subtotal.toFixed(2));
    $('input[name="iva"]').val(iva.toFixed(2));
    $('input[name="total"]').val(total.toFixed(2));

    $('#subtotal-general').text(subtotal.toFixed(2));
    $('#iva-general').text(iva.toFixed(2));
    $('#total-general').text(total.toFixed(2));
};

$(document).off('submit', '#editForm').on('submit', '#editForm', function (e) {
    e.preventDefault();

    let vehiculosSeleccionados = [];
    let hayDuplicados = false;
    $('.id-vehiculo-oculto').each(function() {
        let val = $(this).val();
        if (val) {
            if (vehiculosSeleccionados.includes(val)) hayDuplicados = true;
            vehiculosSeleccionados.push(val);
        }
    });

    if (hayDuplicados) {
        Swal.fire('Atención', 'Has seleccionado el mismo vehículo en varias filas. Por favor, suma las horas en una sola fila para continuar.', 'warning');
        return;
    }

    const $form = $(this);
    const formData = new FormData(this);

    $.ajax({
        url: $form.attr('action'),
        method: 'POST',
        data: formData,
        processData: false,
        contentType: false,
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
            'Accept': 'application/json'
        }
    }).done(function (resp) {
        if (resp.status === 'success') {
            $('#FormOpen').val(0);
            window.consultarUrlAjax(window.routeAlquilerVehiculoIndex, function() {
                if (typeof Swal !== 'undefined') {
                    Swal.fire('¡Actualizado!', resp.message || 'Alquiler actualizado con éxito.', 'success');
                }
            });
        } else if (resp.status === 'error') {
            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    icon: 'error',
                    title: 'Inventario Insuficiente',
                    html: resp.message
                });
            }
        }
    }).fail(function (xhr) {
        let errorMessage = '<ul style="text-align: left; margin-bottom: 0;">';
        let errorTitle = 'Faltan Datos';

        if (xhr.status === 422 && xhr.responseJSON && xhr.responseJSON.errors) {
            const errors = xhr.responseJSON.errors;

            if (errors.id_cliente) errorMessage += `<li>Por favor, busque y seleccione un cliente.</li>`;
            if (errors.fecha_inicio) errorMessage += `<li>La fecha de retiro debe ser hoy o posterior.</li>`;
            if (errors.fecha_fin) errorMessage += `<li>La fecha de devolución debe ser después del retiro.</li>`;
            if (errors.vehiculos) errorMessage += `<li>Debe agregar al menos un vehículo válido.</li>`;
            for (const field in errors) {
                if (field.includes('id_vehiculo')) errorMessage += `<li>Falta seleccionar un vehículo en una de las filas.</li>`;
                if (field.includes('horas')) errorMessage += `<li>Las horas deben ser 1 o mayores.</li>`;
            }
        } else {
            errorMessage += `<li>Error de comunicación con el servidor.</li>`;
            errorTitle = 'Error Interno';
        }
        errorMessage += '</ul>';

        if (typeof Swal !== 'undefined') {
            Swal.fire({
                icon: 'warning',
                title: errorTitle,
                html: errorMessage,
            });
        }
    });
});

// Ajustar min de fecha de devolución cuando cambie la fecha de retiro
$('#fecha_inicio').on('change', function() {
    const start = $(this).val();
    if (!start) return;
    const minDate = new Date(start);
    minDate.setDate(minDate.getDate() + 1);
    const y = minDate.getFullYear();
    const m = String(minDate.getMonth() + 1).padStart(2, '0');
    const d = String(minDate.getDate()).padStart(2, '0');
    const minStr = `${y}-${m}-${d}`;
    $('#fecha_fin').attr('min', minStr);
    if ($('#fecha_fin').val() && $('#fecha_fin').val() < minStr) {
        $('#fecha_fin').val(minStr);
    }
});

$(document).ready(function() {
    window.inicializarFormularioAlquilerEdicion();
});
</script>
