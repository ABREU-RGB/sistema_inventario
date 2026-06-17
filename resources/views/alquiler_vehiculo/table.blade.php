{{-- 
    ========================================================================
    VISTA DE LA TABLA PRINCIPAL Y MODALES (table.blade.php)
    Esta vista se encarga de mostrar la lista de préstamos, el buscador,
    y los modales (ventanas emergentes) para filtrar, ver detalles, 
    entregar y anular.
    ========================================================================
--}}

{{-- MODAL 1: FILTRADO POR FECHAS --}}
<div class="modal fade" id="filterModal" tabindex="-1" role="dialog" aria-labelledby="filterModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <h5 class="modal-title" id="filterModalLabel">
                    <i class="fas fa-filter mr-2"></i>Filtrar por rango de fechas
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <label for="fecha_inicio" class="font-weight-bold">Fecha de inicio</label>
                    <input type="date" class="form-control" id="fecha_inicio" name="fecha_inicio" required>
                    <small class="form-text text-muted">Selecciona desde cuándo quieres buscar.</small>
                    <span class="error-message text-danger" id="error_fecha_inicio" style="display: none; font-size: 13px;"></span>
                </div>
                <div class="form-group">
                    <label for="fecha_fin" class="font-weight-bold">Fecha de fin</label>
                    <input type="date" class="form-control" id="fecha_fin" name="fecha_fin" required>
                    <small class="form-text text-muted">Selecciona hasta cuándo quieres buscar.</small>
                    <span class="error-message text-danger" id="error_fecha_fin" style="display: none; font-size: 13px;"></span>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                <button class="btn btn-primary" id="btnFiltrar" onclick="window.filtrarTabla()">Aplicar Filtro</button>
            </div>
        </div>
    </div>
</div>

{{-- CONTENEDOR PRINCIPAL DE LA TABLA --}}
<div class="row" id="contenedor-tabla-principal">
    <div class="col-md-12">
        <div class="card card-outline card-primary shadow-sm">
            <div class="card-header">
                <h3 class="card-title mt-1"><b>Gestión de Alquileres Registrados</b></h3>
                
                {{-- Botones de Acción Superiores --}}
                <div class="d-flex card-tools">
                    <button type="button" class="btn btn-info mr-1" data-toggle="modal" data-target="#filterModal" title="Filtrar por fecha">
                        <i class="fas fa-calendar-alt"></i> Filtrar Fechas
                    </button>
 
                        <a href="javascript:void(0)" onclick="window.solicitarUrl('{{ route('alquiler_vehiculo.create') }}')" class="btn btn-primary shadow-sm">
                            <i class="fas fa-plus"></i> <b>Nuevo Préstamo</b>
                        </a>
                    </div>
                </div>
            </div>

            <div class="card-body">
                {{-- Buscador Dinámico por Nombre --}}
                <div class="mb-3 d-flex" style="max-width: 400px;">
                    <div class="input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text bg-primary border-primary"><i class="fas fa-search text-white"></i></span>
                        </div>
                        <input type="text" name="buscar" id="buscar" class="form-control" placeholder="Buscar por nombre del estudiante..." value="{{ $buscar ?? '' }}">
                    </div>
                </div>

                {{-- Tabla de Datos --}}
                <div class="table-responsive">
                    <table id="example1" class="table table-bordered table-striped table-hover table-sm">
                        <thead class="bg-light">
                            <tr>
                                <th>Cliente</th>
                                <th class="text-center">Fecha Inicio</th>
                                <th class="text-center">Fecha Fin</th>
                                <th class="text-center">Estado</th>
                                <th class="text-center">Registro</th>
                                <th class="text-center" style="width: 15%;">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($data as $alquiler)
                                <tr>
                                    <td class="align-middle">{{ $alquiler->name }}</td>
                                    <td class="text-center align-middle">{{ \Carbon\Carbon::parse($alquiler->fecha_inicio)->format('d/m/Y') }}</td>
                                    <td class="text-center align-middle">{{ \Carbon\Carbon::parse($alquiler->fecha_fin)->format('d/m/Y') }}</td>

                                    <td class="text-center align-middle">
                                        @if ($alquiler->estatus == 1)
                                            <span class="badge badge-warning px-2 py-1">En curso</span>
                                        @elseif ($alquiler->estatus == 2)
                                            <span class="badge badge-success px-2 py-1">Entregado</span>
                                        @else
                                            <span class="badge badge-danger px-2 py-1">Anulado</span>
                                        @endif
                                    </td>
                                    
                                    <td class="text-center align-middle">{{ \Carbon\Carbon::parse($alquiler->created_at)->format('d/m/Y') }}</td>
                                    
                                    <td class="text-center align-middle">
                                        {{-- Botón: Ver Detalles --}}
                                        <button type="button" class="btn btn-info btn-sm m-1 shadow-sm" title="Ver detalles de vehículos"
                                            data-id="{{ $alquiler->id }}"
                                            data-nombre="{{ addslashes($alquiler->name) }}"
                                            data-cantidad="0"
                                            data-inicio="{{ $alquiler->fecha_inicio }}"
                                            data-fin="{{ $alquiler->fecha_fin }}"
                                            data-desc="{{ $alquiler->descripcion }}"
                                            data-estatus="{{ $alquiler->estatus }}"
                                            onclick="window.verDetallesAlquiler(this, '{{ route('alquiler_vehiculo.details') }}')">
                                            <i class="fas fa-eye"></i>
                                        </button>

                                        {{-- Botones condicionales: Solo si está Activo (Estatus 1) --}}
                                        @if ($alquiler->estatus == 1)
                                            <button type="button" class="btn btn-success btn-sm m-1 shadow-sm" title="Confirmar Devolución"
                                                onclick="window.abrirModalConfirmarEntrega({{ $alquiler->id }}, '{{ addslashes($alquiler->name) }}')">
                                                <i class="fas fa-check-double"></i>
                                            </button>

                                            <a href="javascript:void(0)" onclick="window.solicitarUrl('{{ route('alquiler_vehiculo.edit', $alquiler->id) }}')" class="btn btn-warning btn-sm m-1 shadow-sm" title="Editar Préstamo">
                                                <i class="fas fa-edit text-white"></i>
                                            </a>

                                            <button type="button" class="btn btn-danger btn-sm m-1 shadow-sm" title="Anular Préstamo"
                                                onclick="window.abrirModalConfirmarAnulacion({{ $alquiler->id }}, '{{ addslashes($alquiler->name) }}')">
                                                <i class="fas fa-trash-alt"></i>
                                            </button>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center py-4 text-muted">
                                        <i class="fas fa-folder-open fa-2x mb-2"></i><br>
                                        No se encontraron préstamos registrados en el sistema.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- Contenedor de Paginación --}}
                <div class="d-flex justify-content-center mt-3" id="paginacion-container">
                    {{ $data->links() }}
                </div>
            </div>
        </div>
    </div>
</div>

{{-- MODAL 2: VER DETALLES (Muestra los libros exactos que se prestaron) --}}
<div class="modal fade" id="modal-detalles-dinamico" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-info text-white">
                <h5 class="modal-title"><i class="fas fa-list-ul mr-2"></i> Detalles del préstamo #<span id="det-id"></span></h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body bg-light">
                <div id="det-info-general" class="mb-3 p-3 bg-white rounded shadow-sm">
                    <p class="mb-1"><b>Cliente:</b> <span id="det-nombre" class="text-primary"></span></p>
                    <p class="mb-1"><b>Vehículos en total:</b> <span id="det-cantidad"></span> Modelo(s)</p>
                    <p class="mb-1"><b>Retiro:</b> <span id="det-inicio"></span> | <b>Devolución:</b> <span id="det-fin"></span></p>
                    <p class="mb-1"><b>Observaciones:</b> <span id="det-desc" class="text-muted"></span></p>
                    <p class="mb-0 mt-2"><b>Estado Actual:</b> <span id="det-estatus"></span></p>
                </div>
                
                {{-- Spinner de Carga --}}
                <div id="det-cargando" class="text-center py-4">
                    <i class="fas fa-spinner fa-spin fa-2x text-info"></i>
                    <p class="mt-2 text-muted">Consultando inventario...</p>
                </div>
                
                {{-- Lista Dinámica de Vehículos --}}
                <div id="det-contenido" style="display:none;">
                    <h5 class="font-weight-bold text-dark border-bottom pb-2">Desglose de Vehículos</h5>
                    <div class="list-group shadow-sm" id="lista-vehiculos-dinamica"></div>
                </div>
            </div>
            <div class="modal-footer bg-white border-top-0">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar Detalles</button>
            </div>
        </div>
    </div>
</div>

{{-- MODAL 3: CONFIRMAR ENTREGA (Devuelve el stock a la biblioteca) --}}
<div class="modal fade" id="modalConfirmarEntrega" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content border-success shadow">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title"><i class="fas fa-check-circle mr-2"></i> Confirmar Devolución</h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="formEntregaDinamico" method="POST">
                @csrf
                <div class="modal-body text-center py-4">
                    <i class="fas fa-book-reader fa-3x text-success mb-3"></i>
                    <h5 class="font-weight-normal">¿El Cliente <strong id="nombreEstudianteEntrega" class="text-dark"></strong> ha devuelto los vehiculos en buen estado?</h5>
                    <p class="text-muted small mt-2">Esta acción actualizará el inventario automáticamente.</p>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-success shadow-sm"><i class="fas fa-check"></i> Sí, marcar como Entregado</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- MODAL 4: CONFIRMAR ANULACIÓN (Borrado Lógico) --}}
<div class="modal fade" id="modalConfirmarAnular" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content border-danger shadow">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title"><i class="fas fa-exclamation-triangle mr-2"></i> Confirmar Anulación</h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="formAnularDinamico" method="POST">
                @csrf
                @method('DELETE')
                <div class="modal-body text-center py-4">
                    <i class="fas fa-trash-alt fa-3x text-danger mb-3"></i>
                    <h5 class="font-weight-normal">¿Estás seguro de que deseas anular el Alquiler de <strong id="nombreEstudianteAnular" class="text-dark"></strong>?</h5>
                    <p class="text-muted small mt-2">El stock reservado será devuelto al sistema. Esta acción no se puede deshacer.</p>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-danger shadow-sm"><i class="fas fa-trash"></i> Sí, Anular Registro</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
/**
 * ============================================================================
 * LÓGICA DE LA VISTA (JavaScript)
 * Aquí controlamos cómo la página interactúa con el Controlador sin recargar.
 * Ideal para explicar en clase: Usamos Fetch y AJAX para dar una experiencia fluida.
 * ============================================================================
 */

    // Base URL para las rutas de alquileres
    window.routeAlquilerVehiculoBase = "{{ url('alquiler_vehiculo') }}";
    window.routeAlquilerVehiculoIndex = "{{ route('alquiler_vehiculo.index') }}";

    /**
     * FUNCIÓN: recargarTabla
     * Esta función simula lo que hace un framework moderno (como React). 
     * Va al servidor, pide la tabla actualizada y reemplaza SOLO el HTML viejo, 
     * ahorrando recursos en el navegador.
     */
    window.recargarTabla = function(filtros = {}) {
        const table = document.getElementById('example1');
        if (!table) return;

        // Construimos la URL con los filtros (Ej: /alquileres_vehiculo?buscar=Juan&fecha_inicio=2026-05-01)
        let queryParams = [];
        for (let key in filtros) {
            if (filtros[key]) queryParams.push(`${key}=${encodeURIComponent(filtros[key])}`);
        }
        let url = `${window.routeAlquilerVehiculoIndex}?` + queryParams.join('&');

        // Fetch es la forma moderna de hacer peticiones HTTP en JS
        fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
            .then(response => response.text())
            .then(html => {
                // DOMParser analiza el texto HTML que manda el servidor y lo convierte en nodos leíbles
                const parser = new DOMParser();
                const doc = parser.parseFromString(html, 'text/html');
                
                // Reemplazamos el cuerpo de la tabla (tbody) y la paginación de forma atómica
                const nuevoTbody = doc.querySelector('#example1 tbody');
                const tbodyActual = table.querySelector('tbody');
                if (nuevoTbody && tbodyActual) tbodyActual.innerHTML = nuevoTbody.innerHTML;

                const nuevaPag = doc.querySelector('#paginacion-container');
                const pagActual = document.querySelector('#paginacion-container');
                if (nuevaPag && pagActual) pagActual.innerHTML = nuevaPag.innerHTML;

                // Importante: Volvemos a encender los eventos para los botones nuevos
                window.inicializarEventosTabla();
            })
            .catch(err => console.error('Error al actualizar la tabla:', err));
    };

    /**
     * FUNCIÓN: filtrarTabla
     * Valida que las fechas seleccionadas en el Modal tengan sentido lógico.
     */
    window.filtrarTabla = function() {
        const errInicio = document.getElementById('error_fecha_inicio');
        const errFin = document.getElementById('error_fecha_fin');
        
        errInicio.style.display = 'none';
        errFin.style.display = 'none';

        let inicio = document.getElementById('fecha_inicio').value;
        let fin = document.getElementById('fecha_fin').value;
        let valid = true;

        if (!inicio) { errInicio.textContent = 'Seleccione una fecha.'; errInicio.style.display = 'block'; valid = false; }
        if (!fin) { errFin.textContent = 'Seleccione una fecha.'; errFin.style.display = 'block'; valid = false; }
        if (inicio && fin && inicio > fin) {
            errInicio.textContent = 'La fecha de inicio no puede ser mayor al fin.'; errInicio.style.display = 'block'; valid = false;
        }

        if (valid) {
            $('#filterModal').modal('hide');
            window.recargarTabla({ fecha_inicio: inicio, fecha_fin: fin }); 
        }
    };


    /**
     * MODAL DINÁMICO: VER DETALLES
     * En clase: Explicar cómo pasamos datos de la vista HTML (data-atributos) a la ventana flotante.
     */
    window.verDetallesAlquiler = function(boton, url) {
        const $btn = $(boton);
        const id = $btn.data('id');
        const est = $btn.data('estatus');

        let badge = est == 1 ? '<span class="badge badge-warning px-2 py-1">En curso</span>' :
                    est == 2 ? '<span class="badge badge-success px-2 py-1">Entregado</span>' :
                               '<span class="badge badge-danger px-2 py-1">Anulado</span>';

        document.getElementById('det-id').textContent = id;
        document.getElementById('det-nombre').textContent = $btn.data('nombre');
        document.getElementById('det-cantidad').textContent = $btn.data('cantidad');
        document.getElementById('det-inicio').textContent = $btn.data('inicio');
        document.getElementById('det-fin').textContent = $btn.data('fin');
        document.getElementById('det-desc').textContent = $btn.data('desc') || 'Sin observaciones.';
        document.getElementById('det-estatus').innerHTML = badge;

        $('#modal-detalles-dinamico').modal('show');
        $('#det-cargando').show();
        $('#det-contenido').hide(); 
        
        // Consultamos al servidor la lista exacta de vehículos de este alquiler
        $.ajax({
            url: url, type: 'GET', data: { id: id },
            headers: { 'X-Requested-With': 'XMLHttpRequest' },
            success: function(resp) {
                if (resp.status === 'success') {
                    let html = '';
                    resp.data.forEach(l => {
                        html += `<div class="list-group-item mb-2 p-3 border rounded shadow-sm">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <div>
                                            <h6 class="mb-1 font-weight-bold">${l.modelo || 'Sin modelo'}</h6>
                                            <p class="mb-1 text-muted small">Placa: ${l.placa || 'N/D'}</p>
                                            <p class="mb-1 text-muted small">Color: ${l.color || 'N/D'} | Serie: ${l.serial || 'N/D'}</p>
                                            <p class="mb-1 text-muted small">Precio / Hora: $${parseFloat(l.precio_por_hora || 0).toFixed(2)}</p>
                                        </div>
                                        <div class="text-right">
                                            <div class="small text-dark">Subtotal: $${parseFloat(l.subtotal_vehiculo || 0).toFixed(2)}</div>
                                            <div class="small text-dark">IVA: $${parseFloat(l.iva_vehiculo || 0).toFixed(2)}</div>
                                            <div class="font-weight-bold">Total: $${parseFloat(l.total_vehiculo || 0).toFixed(2)}</div>
                                        </div>
                                    </div>
                                </div>`;
                    });
                    document.getElementById('lista-vehiculos-dinamica').innerHTML = html || '<div class="alert alert-warning">Sin registros de vehículos.</div>';
                    document.getElementById('det-cantidad').textContent = resp.data.length;
                    $('#det-cargando').hide(); 
                    $('#det-contenido').show(); 
                }
            }
        });
    };

    window.abrirModalConfirmarEntrega = function(id, nom) {
        document.getElementById('formEntregaDinamico').action = `${window.routeAlquilerVehiculoBase}/${id}/entregar`;
        document.getElementById('nombreEstudianteEntrega').textContent = nom;
        $('#modalConfirmarEntrega').modal('show');
    };

    window.abrirModalConfirmarAnulacion = function(id, nom) {
        document.getElementById('formAnularDinamico').action = `${window.routeAlquilerVehiculoBase}/${id}`;
        document.getElementById('nombreEstudianteAnular').textContent = nom;
        $('#modalConfirmarAnular').modal('show');
    };

    /**
     * INICIALIZADOR DE EVENTOS (El "Motor" de interactividad)
     */
    window.inicializarEventosTabla = function() {
        
        // TÉCNICA: "Debounce" (Retardo). 
        // En lugar de hacer una consulta a la BD por cada letra que el usuario presiona,
        // esperamos medio segundo (500ms) a que termine de escribir.
        let temporizador;
        $(document).off('keyup', '#buscar').on('keyup', '#buscar', function() {
            clearTimeout(temporizador);
            temporizador = setTimeout(() => { 
                window.recargarTabla({ buscar: $(this).val().trim() }); 
            }, 500);
        });

        // MANEJO DE ENVÍOS (Entregar y Anular)
        $(document).off('submit', '#formEntregaDinamico, #formAnularDinamico').on('submit', '#formEntregaDinamico, #formAnularDinamico', function(e) {
            e.preventDefault();
            const $f = $(this);
            const mId = $f.closest('.modal').attr('id'); 

            $.ajax({
                url: $f.attr('action'), method: 'POST', data: $f.serialize(),
                success: function(resp) {
                    $(`#${mId}`).modal('hide'); 
                    
                    // Si el servidor nos dice que todo fue un éxito:
                    if (resp.status === 'success') {
                        if (typeof Swal !== 'undefined') Swal.fire('¡Éxito!', resp.message, 'success');
                        window.recargarTabla(); 
                    } else {
                        // Si el servidor detectó un error (Ej: Inconsistencia de base de datos)
                        if (typeof Swal !== 'undefined') Swal.fire('Atención', resp.message, 'warning');
                    }
                },
                error: function(xhr) {
                    // Si el sistema colapsa o hay un error 500, capturamos el mensaje amigable
                    const msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Error inesperado en el servidor.';
                    if (typeof Swal !== 'undefined') Swal.fire('Error del Sistema', msg, 'error');
                }
            });
        });

        // Paginación sin recargar página
        $(document).off('click', '.pagination a').on('click', '.pagination a', function(e) {
            e.preventDefault();
            const path = $(this).attr('href');
            if (typeof window.consultarUrlAjax === 'function') window.consultarUrlAjax(path);
            else window.location.href = path; 
        });
    };
</script>