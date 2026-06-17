<div class="card card-outline card-primary shadow">
    <div class="card-header">
        <h3 class="card-title"><b>Registrar Nuevo Préstamo</b></h3>
    </div>
    
    {{-- Formulario de Préstamo con validación deshabilitada para manejo manual via AJAX --}}
    <form action="{{ route('prestamo.store') }}" method="POST" id="form-prestamo" novalidate>
        @csrf
        <div class="card-body">
            
            {{-- BLOQUE 1: DATOS GENERALES --}}
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group position-relative">
                        <label for="estudiante_id">Estudiante <span class="text-danger">*</span></label>
                        <input type="text" class="form-control busqueda-estudiante @error('estudiante_id') is-invalid @enderror" 
                               placeholder="Escriba para buscar o haga clic para ver recientes..." 
                               autocomplete="off" 
                               data-url="{{ route('prestamo.buscarEstudiantes') }}">
                        <input type="hidden" name="estudiante_id" class="id-estudiante-oculto" required>
                        
                        {{-- Contenedor flotante para los resultados de la búsqueda --}}
                        <div class="res-busqueda shadow border rounded bg-white w-100" style="display:none; position:absolute; z-index:1000;"></div>
                    </div>

                    <div class="form-group">
                        <label for="fecha_fin">Fecha de Devolución <span class="text-danger">*</span></label>
                        <input type="date" class="form-control" 
                               id="fecha_fin" name="fecha_fin" required 
                               min="{{ date('Y-m-d', strtotime('+1 day')) }}" value="{{ old('fecha_fin') }}">
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="form-group">
                        <label for="fecha_inicio">Fecha de Retiro <span class="text-danger">*</span></label>
                        <input type="date" class="form-control" 
                               id="fecha_inicio" name="fecha_inicio" required 
                               min="{{ date('Y-m-d') }}" value="{{ old('fecha_inicio') }}">
                    </div>

                    <div class="form-group">
                        <label for="descripcion">Observaciones (Opcional)</label>
                        <textarea class="form-control" 
                                  id="descripcion" name="descripcion" rows="3" maxlength="100" 
                                  placeholder="Notas adicionales sobre el préstamo...">{{ old('descripcion') }}</textarea>
                    </div>
                </div>
            </div>

            {{-- BLOQUE 2: LIBROS SOLICITADOS (Con fondo Azul Clarito) --}}
            <div class="card mt-4 shadow-sm" style="background-color: #eaf4fc; border: 1px solid #b6d4fe;">
                <div class="card-header border-bottom-0">
                    <div class="d-flex justify-content-between align-items-center">
                       <h3 class="card-title mb-0" style="color: #000; font-weight: bold;">
                           <i class="fas fa-book-open text-primary mr-2"></i> Libros Solicitados
                       </h3>
                        <button type="button" class="btn btn-primary btn-sm shadow-sm" id="agregar-libro">
                            <i class="fas fa-plus"></i> Añadir otra fila
                        </button>
                    </div>
                </div>
                
                <div class="card-body py-2">
                    <div id="libros-container">
                        {{-- Fila inicial por defecto --}}
                        <div class="row libro-item mb-2 pb-2 border-bottom border-white">
                            <div class="col-md-6 position-relative">
                                <div class="form-group mb-0">
                                    <label style="color: #000;">Libro</label>
                                    <input type="text" class="form-control busqueda-libro border-primary" 
                                           placeholder="Buscar libro disponible..." 
                                           autocomplete="off" 
                                           data-url="{{ route('prestamo.buscarLibros') }}" required>
                                    <input type="hidden" name="libros[0][libro_id]" class="id-libro-oculto" required>
                                    <div class="res-busqueda shadow border rounded bg-white w-100" style="display:none; position:absolute; z-index:1000;"></div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group mb-0">
                                    <label style="color: #000;">Cantidad</label>
                                    <input type="number" class="form-control border-primary" name="libros[0][cantidad]" min="1" value="1" required>
                                </div>
                            </div>
                            <div class="col-md-3 d-flex align-items-end">
                                {{-- BOTÓN QUITAR EN ROJO COMPLETO --}}
                                <button type="button" class="btn btn-danger btn-eliminar-libro w-100 shadow-sm" disabled>
                                    <i class="fas fa-trash"></i> Quitar
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="card-footer text-right bg-light">
            {{-- BOTÓN CANCELAR EN ROJO COMPLETO --}}
            <button type="button" class="btn btn-danger shadow-sm" onclick="window.solicitarUrl('{{ route('prestamo.index') }}')">
                <i class="fas fa-times"></i> Cancelar
            </button>
            <button type="submit" class="btn btn-primary shadow-sm">
                <i class="fas fa-save"></i> Guardar Préstamo
            </button>
        </div>
    </form>
</div>

<script>
/**
 * ============================================================================
 * LÓGICA DE CREACIÓN DE PRÉSTAMOS
 * Maneja la inyección de nuevas filas y el envío de datos por AJAX.
 * ============================================================================
 */

window.routePrestamoIndex = "{{ route('prestamo.index') }}";

window.inicializarFormularioPrestamoCreacion = function() {
    const $form = $('#form-prestamo');
    if (!$form.length) return;

    let contadorLibros = 0; 

    // Revisamos si el botón de eliminar debe estar activo o no
    window.actualizarBotonesEliminarLibro();

    // INYECCIÓN DINÁMICA: Agregar nueva fila de libro
    $('#agregar-libro').off('click').on('click', function() {
        contadorLibros++; 
        const urlBusqueda = $('.busqueda-libro').first().attr('data-url'); 

        const html = `
            <div class="row libro-item mb-2 pb-2 border-bottom border-white">
                <div class="col-md-6 position-relative">
                    <div class="form-group mb-0">
                        <label style="color: #000;">Libro</label>
                        <input type="text" class="form-control busqueda-libro border-primary" 
                               placeholder="Buscar libro disponible..." 
                               autocomplete="off" data-url="${urlBusqueda}" required>
                        <input type="hidden" name="libros[${contadorLibros}][libro_id]" class="id-libro-oculto" required>
                        <div class="res-busqueda shadow border rounded bg-white w-100" style="display:none; position:absolute; z-index:1000;"></div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group mb-0">
                        <label style="color: #000;">Cantidad</label>
                        <input type="number" class="form-control border-primary" name="libros[${contadorLibros}][cantidad]" min="1" value="1" required>
                    </div>
                </div>
                <div class="col-md-3 d-flex align-items-end">
                    {{-- BOTÓN QUITAR EN ROJO COMPLETO DINÁMICO --}}
                    <button type="button" class="btn btn-danger btn-eliminar-libro w-100 shadow-sm">
                        <i class="fas fa-trash"></i> Quitar
                    </button>
                </div>
            </div>`;
        
        $('#libros-container').append(html); 
        window.actualizarBotonesEliminarLibro(); 
    });

    // Eliminar fila de libro
    $(document).off('click', '.btn-eliminar-libro').on('click', '.btn-eliminar-libro', function() {
        if ($('.libro-item').length > 1) {
            $(this).closest('.libro-item').remove(); 
            window.actualizarBotonesEliminarLibro(); 
        }
    });

    // Encendemos el buscador inteligente para los campos nuevos
    window.activarAutocompletado('.busqueda-estudiante');
    window.activarAutocompletado('.busqueda-libro');
};

/**
 * ENVÍO DEL FORMULARIO Y VALIDACIÓN
 */
$(document).off('submit', '#form-prestamo').on('submit', '#form-prestamo', function (e) {
    e.preventDefault(); 
    
    // 1. VALIDACIÓN FRONTAL: Evitar que pongan el mismo libro en dos filas
    let librosSeleccionados = [];
    let hayDuplicados = false;
    $('.id-libro-oculto').each(function() {
        let val = $(this).val();
        if(val) {
            if(librosSeleccionados.includes(val)) hayDuplicados = true;
            librosSeleccionados.push(val);
        }
    });

    if(hayDuplicados) {
        Swal.fire('Atención', 'Has seleccionado el mismo libro en varias filas. Por favor, suma las cantidades en una sola fila para continuar.', 'warning');
        return; // Detenemos el envío
    }

    // 2. PREPARAR DATOS Y ENVIAR AL SERVIDOR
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
        
        // El servidor respondió correctamente
        if (resp.status === 'success') {
            $('#FormOpen').val(0); // Apagamos alerta de "cambios sin guardar"
            window.consultarUrlAjax(window.routePrestamoIndex, function() {
                if (typeof Swal !== 'undefined') {
                    Swal.fire('¡Registrado!', resp.message || 'Préstamo guardado con éxito.', 'success');
                }
            });
        } 
        // Si el modelo detecta que NO hay stock, entra por aquí (HTTP 200, pero status error)
        else if (resp.status === 'error') {
            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    icon: 'error',
                    title: 'Inventario Insuficiente',
                    html: resp.message // Muestra el mensaje exacto que armamos en el Modelo
                });
            }
        }
        
    }).fail(function (xhr) {
        // Manejo de errores de Laravel (Campos vacíos, fechas mal puestas, etc) HTTP 422
        let errorMessage = '<ul style="text-align: left; margin-bottom: 0;">';
        let errorTitle = 'Faltan Datos';

        if (xhr.status === 422 && xhr.responseJSON && xhr.responseJSON.errors) {
            const errors = xhr.responseJSON.errors;

            if (errors.estudiante_id) errorMessage += `<li>Por favor, busque y seleccione un estudiante.</li>`;
            if (errors.fecha_inicio) errorMessage += `<li>La fecha de retiro debe ser hoy o posterior.</li>`;
            if (errors.fecha_fin) errorMessage += `<li>La fecha de devolución debe ser después del retiro.</li>`;
            if (errors.libros) errorMessage += `<li>Debe agregar al menos un libro válido.</li>`;
            
            // Si hay errores en las filas de los libros
            for (const field in errors) {
                if (field.includes('libro_id')) errorMessage += `<li>Falta seleccionar un libro en una de las filas.</li>`;
                if (field.includes('cantidad')) errorMessage += `<li>La cantidad debe ser 1 o mayor.</li>`;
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

// Inicialización del módulo al cargar la vista
$(document).ready(function() {
    window.inicializarFormularioPrestamoCreacion();
});
</script>