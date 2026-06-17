<div class="card card-outline card-warning shadow">
    <div class="card-header">
        <h3 class="card-title"><b>Modificar Registro de Préstamo #{{ $data->id }}</b></h3>
    </div>
    
    {{-- FORMULARIO DE EDICIÓN ASÍNCRONO --}}
    <form action="{{ route('prestamo.update', $data->id) }}" method="POST" id="editForm" novalidate>
        @csrf
        <div class="card-body">
            
            {{-- BLOQUE 1: DATOS GENERALES --}}
            <div class="row">
                <div class="col-md-6">
                    {{-- Bloque de Entidad: Estudiante --}}
                    <div class="form-group position-relative">
                        <label for="estudiante_id">Estudiante <span class="text-danger">*</span></label>
                        @php $estudianteActual = $estudiantes->firstWhere('id', $data->usuario_id); @endphp
                        
                        <input type="text" class="form-control busqueda-estudiante" 
                               placeholder="Escriba para buscar o clic para ver sugerencias..." 
                               value="{{ $estudianteActual ? $estudianteActual->name : '' }}" 
                               autocomplete="off" 
                               data-url="{{ route('prestamo.buscarEstudiantes') }}" required>
                        
                        <input type="hidden" name="estudiante_id" class="id-estudiante-oculto" value="{{ $data->usuario_id }}" required>
                        <div class="res-busqueda shadow border rounded bg-white w-100" style="display:none; position:absolute; z-index:1000;"></div>
                    </div>

                    <div class="form-group">
                        <label for="fecha_fin">Fecha de Finalización <span class="text-danger">*</span></label>
                        <input type="date" class="form-control" 
                               id="fecha_fin" name="fecha_fin" required 
                               min="{{ date('Y-m-d', strtotime('+1 day')) }}" value="{{ $data->fecha_fin }}">
                    </div>
                </div>

                <div class="col-md-6">
                    {{-- Bloque de Entidad: Temporalidad y Metadatos --}}
                    <div class="form-group">
                        <label for="fecha_inicio">Fecha de Inicio <span class="text-danger">*</span></label>
                        <input type="date" class="form-control" 
                               id="fecha_inicio" name="fecha_inicio" required 
                               min="{{ date('Y-m-d') }}" value="{{ $data->fecha_inicio }}">
                    </div>

                    <div class="form-group">
                        <label for="descripcion">Observaciones Generales</label>
                        <textarea class="form-control" 
                                  id="descripcion" name="descripcion" rows="3" maxlength="100"
                                  placeholder="Detalles del estado del préstamo...">{{ old('descripcion', $data->descripcion) }}</textarea>
                    </div>
                </div>
            </div>

            {{-- BLOQUE 2: SUBSISTEMA DINÁMICO DE DETALLES (Fondo Azul Clarito) --}}
            <div class="card mt-4 shadow-sm" style="background-color: #eaf4fc; border: 1px solid #b6d4fe;">
                <div class="card-header border-bottom-0">
                    <div class="d-flex justify-content-between align-items-center">
                        <h3 class="card-title mb-0" style="color: #000; font-weight: bold;">
                            <i class="fas fa-book-open text-primary mr-2"></i> Libros en Posesión
                        </h3>
                        <button type="button" class="btn btn-primary btn-sm shadow-sm" id="agregar-libro">
                            <i class="fas fa-plus"></i> Añadir Ejemplar
                        </button>
                    </div>
                </div>
                
                <div class="card-body py-2">
                    <div id="libros-container">
                        {{-- Recorremos los libros que ya tiene el préstamo para mostrarlos --}}
                        @foreach ($detalleLibros as $i => $detalle)
                            <div class="row libro-item mb-2 pb-2 border-bottom border-white">
                                <div class="col-md-6 position-relative">
                                    <div class="form-group mb-0">
                                        <label style="color: #000;">Libro</label>
                                        <input type="text" class="form-control busqueda-libro border-primary" 
                                               placeholder="Buscar ejemplar..." 
                                               value="{{ $detalle->titulo }} - {{ $detalle->autor }}" 
                                               autocomplete="off" 
                                               data-url="{{ route('prestamo.buscarLibros') }}" required>
                                        
                                        <input type="hidden" name="libros[{{ $i }}][libro_id]" 
                                               class="id-libro-oculto" value="{{ $detalle->libro_id }}" required>
                                        <div class="res-busqueda shadow border rounded bg-white w-100" style="display:none; position:absolute; z-index:1000;"></div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group mb-0">
                                        <label style="color: #000;">Cantidad</label>
                                        <input type="number" class="form-control cantidad-libro border-primary" 
                                               name="libros[{{ $i }}][cantidad]" min="1" 
                                               value="{{ $detalle->cantidad }}" required>
                                    </div>
                                </div>
                                <div class="col-md-3 d-flex align-items-end">
                                    {{-- Botón rojo sólido para eliminar --}}
                                    <button type="button" class="btn btn-danger btn-eliminar-libro w-100 shadow-sm">
                                        <i class="fas fa-trash"></i> Quitar
                                    </button>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <div class="card-footer text-right bg-light">
            {{-- Botón de cancelar también en rojo sólido --}}
            <button type="button" class="btn btn-danger shadow-sm" onclick="window.solicitarUrl('{{ route('prestamo.index') }}')">
                <i class="fas fa-times"></i> Cancelar Edición
            </button>
            <button type="submit" class="btn btn-primary shadow-sm">
                <i class="fas fa-sync-alt"></i> Actualizar Registro
            </button>
        </div>
    </form>
</div>

<script>
/**
 * ============================================================================
 * MÓDULO DE EDICIÓN DE PRÉSTAMOS (edit.blade.php)
 * Lógica asíncrona para editar, añadiendo las mismas validaciones estrictas
 * de inventario que usamos en la creación.
 * ============================================================================
 */

window.routePrestamoIndex = "{{ route('prestamo.index') }}";

window.inicializarFormularioPrestamoEdicion = function() {
    const form = document.getElementById('editForm');
    if (!form) return;

    // Busca la cantidad de filas que ya existen para que el contador no se pise
    let contadorLibros = 0; 
    form.querySelectorAll('input.id-libro-oculto').forEach(input => {
        const match = input.name.match(/libros\[(\d+)\]/);
        if (match) {
            const idx = parseInt(match[1], 10);
            if (idx > contadorLibros) contadorLibros = idx;
        }
    });

    // Desactiva el botón de quitar si solo hay un libro
    window.actualizarBotonesEliminarLibro();

    // Evento para añadir nuevos libros al editar
    const btnAgregar = form.querySelector('#agregar-libro');
    if (btnAgregar) {
        btnAgregar.onclick = function() {
            contadorLibros++; 
            const container = document.getElementById('libros-container');
            let inputRef = document.querySelector('.busqueda-libro');
            let urlBusqueda = inputRef ? inputRef.getAttribute('data-url') : ''; 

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
                        <button type="button" class="btn btn-danger btn-eliminar-libro w-100 shadow-sm">
                            <i class="fas fa-trash"></i> Quitar
                        </button>
                    </div>
                </div>`;
            container.insertAdjacentHTML('beforeend', html); 
            window.actualizarBotonesEliminarLibro(); 
            // Prender el buscador inteligente en la fila nueva
            window.activarAutocompletado('.busqueda-libro');
        };
    }

    // Evento para eliminar filas
    $(document).off('click', '.btn-eliminar-libro').on('click', '.btn-eliminar-libro', function() {
        if (form.querySelectorAll('.libro-item').length > 1) { 
            $(this).closest('.libro-item').remove(); 
            window.actualizarBotonesEliminarLibro(); 
        }
    });

    // Iniciar buscador inteligente
    window.activarAutocompletado('.busqueda-estudiante');
    window.activarAutocompletado('.busqueda-libro');
};

/**
 * Persistencia del Formulario de Edición
 */
$(document).off('submit', '#editForm').on('submit', '#editForm', function (e) {
    e.preventDefault(); 
    
    // 1. VALIDACIÓN FRONTAL DE DUPLICADOS
    let ids = [];
    let repetido = false;
    $('.id-libro-oculto').each(function() {
        let val = $(this).val();
        if (val) {
            if (ids.includes(val)) repetido = true;
            ids.push(val);
        }
    });

    if (repetido) {
        Swal.fire('Atención', 'No puedes repetir el mismo libro en la lista. Si necesitas más, ajusta la cantidad de la primera fila.', 'warning');
        return;
    }

    // 2. ENVIAR AL SERVIDOR
    var $form = $(this);
    var csrf = $('meta[name="csrf-token"]').attr('content'); 

    $.ajax({
        url: $form.attr('action'), 
        method: 'POST', 
        data: new FormData(this), 
        processData: false, 
        contentType: false, 
        headers: {
            'X-Requested-With': 'XMLHttpRequest', 
            'X-CSRF-TOKEN': csrf, 
            'Accept': 'application/json' 
        }
    }).done(function (resp) {
        if (resp && resp.status === 'success') {
            $('#FormOpen').val(0); // Apaga la alerta de cambios sin guardar
            window.consultarUrlAjax(window.routePrestamoIndex, function () {
                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        icon: 'success',
                        title: '¡Actualizado!',
                        text: resp.message || 'Registro actualizado correctamente.',
                    });
                }
            });
        } else if (resp && resp.status === 'error') {
            // Error de lógica del servidor (Ej. Stock Insuficiente detectado en el Modelo)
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

            if (errors.estudiante_id) errorMessage += `<li>Debe seleccionar un estudiante.</li>`;
            if (errors.fecha_inicio) errorMessage += `<li>La fecha de inicio es requerida y debe ser lógica.</li>`;
            if (errors.fecha_fin) errorMessage += `<li>La fecha de finalización debe ser posterior al inicio.</li>`;
            if (errors.libros) errorMessage += `<li>Debe haber al menos un libro en el préstamo.</li>`;
            
            for (const field in errors) {
                if (field.includes('libro_id')) errorMessage += `<li>Todos los campos de libros deben estar llenos.</li>`;
                if (field.includes('cantidad')) errorMessage += `<li>Ajuste las cantidades a valores válidos.</li>`;
            }
        } else {
            errorMessage += `<li>Error al procesar la actualización en el servidor.</li>`;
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
    window.inicializarFormularioPrestamoEdicion();
});
</script>