<style>
    .btn-purple {
        background-color: hsl(265, 60%, 50%) !important;
        border-color: hsl(265, 60%, 45%) !important;
        color: #fff !important;
        transition: all 0.25s ease-in-out;
    }
    .btn-purple:hover {
        background-color: hsl(265, 65%, 42%) !important;
        border-color: hsl(265, 65%, 38%) !important;
        color: #fff !important;
        transform: translateY(-1px);
        box-shadow: 0 4px 8px rgba(111, 66, 193, 0.2);
    }
    .bg-purple {
        background-color: hsl(265, 60%, 50%) !important;
        color: #fff !important;
    }
    .border-purple {
        border-color: hsl(265, 50%, 80%) !important;
    }
    .text-purple {
        color: hsl(265, 60%, 50%) !important;
    }
    .shadow-xs {
        box-shadow: 0 1px 3px rgba(0,0,0,0.05);
    }
</style>

<div class="row">
    <div class="col-md-12">
        <div class="card card-outline card-primary">
            <div class="card-header">
                <h3 class="card-title"><b>Vehículos registrados</b></h3>
                <div class="card-tools">
                    <a href="javascript:void(0)" onclick="GoTo('{{ route('vehiculos.create') }}')"
                        class="btn btn-primary">
                        <i class="fas fa-plus"></i>
                        <b>Crear Nuevo</b>
                    </a>
                    <button class="btn btn-success ml-2" data-toggle="modal" data-target="#modalMarcas">
                        <i class="fas fa-tags"></i> <b>Marcas</b>
                    </button>
                    <button class="btn btn-info ml-2 text-white" data-toggle="modal" data-target="#modalTipos">
                        <i class="fas fa-car"></i> <b>Tipos de Vehículo</b>
                    </button>
                </div>
            </div>
            <div class="card-body" style="display: block;">
                @if(isset($conteoExistencias) && !$conteoExistencias->isEmpty())
                <div class="row mb-3">
                    <div class="col-12">
                        <div class="card card-outline card-secondary collapsed-card mb-2">
                            <div class="card-header p-2">
                                <h3 class="card-title text-sm"><i class="fas fa-warehouse mr-1 text-purple"></i> <b>Resumen de Existencias de Modelos</b></h3>
                                <div class="card-tools">
                                    <button type="button" class="btn btn-tool" data-card-widget="collapse">
                                        <i class="fas fa-plus text-purple"></i>
                                    </button>
                                </div>
                            </div>
                            <div class="card-body p-2" style="display: none;">
                                <div class="row">
                                    @foreach($conteoExistencias as $item)
                                        <div class="col-md-3 col-sm-6 col-12 mb-2">
                                            <div class="info-box bg-light shadow-sm border p-2 mb-0" style="min-height: auto;">
                                                <span class="info-box-icon bg-purple text-white text-xs" style="width: 35px; height: 35px; line-height: 35px; min-width: 35px;"><i class="fas fa-car"></i></span>
                                                <div class="info-box-content p-0 pl-2">
                                                    <span class="info-box-text text-xs font-weight-bold" style="white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">{{ $item->nombre_marca }}</span>
                                                    <span class="info-box-number text-xs text-muted" style="font-size: 11px !important;">{{ $item->modelo }}: <span class="badge bg-purple">{{ $item->cantidad }}</span></span>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @endif

                <form action="{{ route('vehiculos.index') }}" method="GET" class="mb-3 d-flex" style="max-width: 400px;">
                    <input type="text" name="buscar" class="form-control me-2"
                        placeholder="Buscar por modelo, marca, placa o serial" value="{{ $buscar ?? '' }}">
                    <button type="submit" class="btn btn-primary">Buscar</button>
                </form>

                <table id="example1" class="table table-bordered table-striped table-hover table-sm" border="1">
                    <thead>
                        <tr>
                            <th>Modelo</th>
                            <th>Marca</th>
                            <th>Placa</th>
                            <th>Estado</th>
                            <th>Año</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>

                        @if ($vehiculos->isEmpty())
                            <tr>
                                <td colspan="6" style="text-align: center;">No se encontraron vehículos.</td>
                            </tr>
                        @endif

                        @foreach ($vehiculos as $vehiculo)
                            <tr>
                                <td>
                                    <b>{{ $vehiculo->modelo }}</b>
                                    <span class="badge bg-purple ml-2" title="Unidades en inventario">
                                        <i class="fas fa-warehouse mr-1"></i>{{ $vehiculo->total_existencias ?? 1 }}
                                    </span>
                                </td>
                                <td>{{ $vehiculo->nombre_marca ?? $vehiculo->marca }}</td>
                                <td>{{ $vehiculo->placa }}</td>
                                <td>
                                    @if($vehiculo->status === 1)
                                        <span class="badge bg-success px-2 py-1"><i class="fas fa-check-circle mr-1"></i>Disponible</span>
                                    @else
                                        <span class="badge bg-danger px-2 py-1"><i class="fas fa-lock mr-1"></i>No Disponible</span>
                                    @endif
                                </td>
                                <td>{{ $vehiculo->año }}</td>
                                <td>
                                    <a href="#viewModal{{ $vehiculo->id_vehiculo }}" data-toggle="modal" class="btn btn-info"
                                        title="Ver detalles"><i class="fas fa-eye"></i></a>

                                    @if($vehiculo->status === 1)
                                        <button type="button" class="btn btn-purple shadow-sm mr-1" onclick="cargarAlquileresDelVehiculo({{ $vehiculo->id_vehiculo }}, '{{ $vehiculo->modelo }}', '{{ $vehiculo->placa }}')" title="Gestionar Alquileres">
                                            <i class="fas fa-key text-white"></i>
                                        </button>
                                    @else
                                        <button type="button" class="btn btn-secondary shadow-sm mr-1" disabled title="Vehículo en alquiler activo">
                                            <i class="fas fa-lock text-white"></i>
                                        </button>
                                    @endif

                                    <!-- Modal -->
                                    <div class="modal fade" id="viewModal{{ $vehiculo->id_vehiculo }}" tabindex="-1"
                                        role="dialog" aria-labelledby="viewModalLabel{{ $vehiculo->id_vehiculo }}"
                                        aria-hidden="true">
                                        <div class="modal-dialog" role="document">
                                            <div class="modal-content">
                                                <div class="modal-header bg-info">
                                                    <h5 class="modal-title" id="viewModalLabel{{ $vehiculo->id_vehiculo }}">
                                                        <i class="fas fa-car mr-2"></i>Detalles del Vehículo
                                                    </h5>
                                                    <button type="button" class="close text-white" data-dismiss="modal"
                                                        aria-label="Close">
                                                        <span aria-hidden="true">&times;</span>
                                                    </button>
                                                </div>
                                                <div class="modal-body p-0">
                                                    <div class="card card-widget widget-user-2 shadow-sm mb-0">
                                                        <div class="widget-user-header bg-info">
                                                            <div class="widget-user-image">
                                                                <i class="fas fa-car-side fa-3x text-white img-circle elevation-2 d-flex justify-content-center align-items-center" style="width: 65px; height: 65px; background: rgba(0,0,0,0.2);"></i>
                                                            </div>
                                                            <h3 class="widget-user-username text-white" style="margin-left: 80px;"><b>{{ $vehiculo->modelo }}</b></h3>
                                                            <h5 class="widget-user-desc text-white" style="margin-left: 80px;">{{ $vehiculo->nombre_marca ?? $vehiculo->marca }} - {{ $vehiculo->año }}</h5>
                                                        </div>
                                                        <div class="card-footer p-0">
                                                            <ul class="nav flex-column">
                                                                <li class="nav-item">
                                                                    <div class="nav-link text-dark">
                                                                        <b><i class="fas fa-id-card text-muted mr-2"></i> Placa:</b> <span class="float-right badge bg-primary" style="font-size: 14px;">{{ $vehiculo->placa }}</span>
                                                                    </div>
                                                                </li>
                                                                <li class="nav-item">
                                                                    <div class="nav-link text-dark">
                                                                        <b><i class="fas fa-tachometer-alt text-muted mr-2"></i> Kilometraje:</b> <span class="float-right badge bg-info" style="font-size: 14px;">{{ number_format($vehiculo->kilometraje) }} km</span>
                                                                    </div>
                                                                </li>
                                                                <li class="nav-item">
                                                                    <div class="nav-link text-dark">
                                                                        <b><i class="fas fa-palette text-muted mr-2"></i> Color:</b> <span class="float-right badge bg-secondary" style="font-size: 14px;">{{ $vehiculo->color }}</span>
                                                                    </div>
                                                                </li>
                                                                <li class="nav-item">
                                                                    <div class="nav-link text-dark">
                                                                        <b><i class="fas fa-gas-pump text-muted mr-2"></i> Combustible:</b> <span class="float-right badge bg-warning" style="font-size: 14px;">{{ $vehiculo->tipo_combustible }}</span>
                                                                    </div>
                                                                </li>
                                                                <li class="nav-item">
                                                                    <div class="nav-link text-dark">
                                                                        <b><i class="fas fa-cogs text-muted mr-2"></i> Motor:</b> <span class="float-right badge bg-dark" style="font-size: 14px;">{{ $vehiculo->tipo_motor }}</span>
                                                                    </div>
                                                                </li>
                                                                <li class="nav-item">
                                                                    <div class="nav-link text-dark">
                                                                        <b><i class="fas fa-random text-muted mr-2"></i> Transmisión:</b> <span class="float-right badge bg-light border" style="font-size: 14px;">{{ $vehiculo->tipo_transmision }}</span>
                                                                    </div>
                                                                </li>
                                                                <li class="nav-item">
                                                                    <div class="nav-link text-dark">
                                                                        <b><i class="fas fa-barcode text-muted mr-2"></i> Serial:</b> <span class="float-right font-weight-bold">{{ $vehiculo->serial }}</span>
                                                                    </div>
                                                                </li>
                                                                <li class="nav-item">
                                                                    <div class="nav-link text-dark">
                                                                        <b><i class="fas fa-truck-pickup text-muted mr-2"></i> Tipo de Vehículo:</b> <span class="float-right badge bg-success" style="font-size: 14px;">{{ $vehiculo->nombre_tipo_vehiculo ?? $vehiculo->tipo_vehiculo }}</span>
                                                                    </div>
                                                                </li>
                                                                <li class="nav-item">
                                                                    <div class="nav-link text-dark">
                                                                        <b><i class="fas fa-clipboard-check text-muted mr-2"></i> Condición:</b> <span class="float-right font-weight-bold">{{ $vehiculo->condicion }}</span>
                                                                    </div>
                                                                </li>
                                                                <li class="nav-item">
                                                                    <div class="nav-link text-dark">
                                                                        <b><i class="fas fa-calendar-check text-muted mr-2"></i> Disponibilidad:</b>
                                                                        <span class="float-right badge {{ $vehiculo->estado === 'Disponible' ? 'bg-success' : 'bg-danger' }}" style="font-size: 14px;">
                                                                            {{ $vehiculo->estado }}
                                                                        </span>
                                                                    </div>
                                                                </li>
                                                                <li class="nav-item">
                                                                    <div class="nav-link text-dark">
                                                                        <b><i class="fas fa-power-off text-muted mr-2"></i> Estatus:</b> 
                                                                        <span class="float-right badge {{ $vehiculo->status == 1 ? 'bg-success' : 'bg-danger' }}" style="font-size: 14px;">
                                                                            {{ $vehiculo->status == 1 ? 'Activo' : 'Inactivo' }}
                                                                        </span>
                                                                    </div>
                                                                </li>
                                                            </ul>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary"
                                                        data-dismiss="modal">Cerrar</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <a href="javascript:void(0)"
                                        onclick="GoTo('{{ route('vehiculos.edit', $vehiculo->id_vehiculo) }}')"
                                        class="btn btn-warning" title="Editar">
                                        <i class="fas fa-edit text-white"></i>
                                    </a>

                                    <button type="button" class="btn btn-danger" data-toggle="modal"
                                        data-target="#confirmarEliminar{{ $vehiculo->id_vehiculo }}" title="Eliminar">
                                        <i class="fas fa-trash"></i>
                                    </button>

                                    <!-- Modal de confirmación -->
                                    <div class="modal fade" id="confirmarEliminar{{ $vehiculo->id_vehiculo }}" tabindex="-1"
                                        role="dialog" aria-labelledby="modalLabel{{ $vehiculo->id_vehiculo }}"
                                        aria-hidden="true">
                                        <div class="modal-dialog" role="document">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title" id="modalLabel{{ $vehiculo->id_vehiculo }}">
                                                        Confirmar eliminación</h5>
                                                    <button type="button" class="close" data-dismiss="modal"
                                                        aria-label="Cerrar">
                                                        <span aria-hidden="true">&times;</span>
                                                    </button>
                                                </div>
                                                <div class="modal-body">
                                                    ¿Estás seguro de que deseas eliminar este vehículo?
                                                </div>
                                                <div class="modal-footer">
                                                    <form action="{{ url('vehiculos/' . $vehiculo->id_vehiculo) }}"
                                                        method="POST">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="button" class="btn btn-secondary"
                                                            data-dismiss="modal">Cancelar</button>
                                                        <button type="submit" class="btn btn-danger">Eliminar</button>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                <div class="d-flex justify-content-center mt-3">
                    {{ $vehiculos->appends(['buscar' => $buscar])->links() }}
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Marcas -->
<div class="modal fade" id="modalMarcas" tabindex="-1" role="dialog" aria-labelledby="modalMarcasLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header bg-success">
                <h5 class="modal-title" id="modalMarcasLabel">Gestionar Marcas</h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Cerrar">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form action="{{ route('vehiculos.marcas.store') }}" method="POST" class="mb-4">
                    @csrf
                    <div class="input-group">
                        <input type="text" name="marca" class="form-control" placeholder="Nueva marca" required>
                        <div class="input-group-append">
                            <button type="submit" class="btn btn-success">Agregar</button>
                        </div>
                    </div>
                </form>
                
                <table class="table table-sm table-bordered">
                    <thead>
                        <tr>
                            <th>Marca</th>
                            <th style="width: 80px; text-align:center;">Acción</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($marcas as $marca)
                        <tr>
                            <td>{{ $marca->marca }}</td>
                            <td style="text-align:center;">
                                <form action="{{ route('vehiculos.marcas.destroy', $marca->id_marca) }}" method="POST" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm" title="Eliminar"><i class="fas fa-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal Tipos Vehículo -->
<div class="modal fade" id="modalTipos" tabindex="-1" role="dialog" aria-labelledby="modalTiposLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header bg-info">
                <h5 class="modal-title text-white" id="modalTiposLabel">Gestionar Tipos de Vehículo</h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Cerrar">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form action="{{ route('vehiculos.tipos.store') }}" method="POST" class="mb-4">
                    @csrf
                    <div class="input-group">
                        <input type="text" name="tipo_vehiculo" class="form-control" placeholder="Nuevo tipo" required>
                        <div class="input-group-append">
                            <button type="submit" class="btn btn-info text-white">Agregar</button>
                        </div>
                    </div>
                </form>
                
                <table class="table table-sm table-bordered">
                    <thead>
                        <tr>
                            <th>Tipo de Vehículo</th>
                            <th style="width: 80px; text-align:center;">Acción</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($tipos_vehiculos as $tipo)
                        <tr>
                            <td>{{ $tipo->tipo_vehiculo }}</td>
                            <td style="text-align:center;">
                                <form action="{{ route('vehiculos.tipos.destroy', $tipo->id_tipo_vehiculo) }}" method="POST" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm" title="Eliminar"><i class="fas fa-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Sección Integrada de Alquileres de Vehículo -->
<div id="seccion-alquileres-integrada" class="mt-4 shadow-sm rounded p-3 bg-light" style="display: none; border: 1px dashed #6f42c1;">
    <!-- loaded via ajax -->
</div>

<script>
    function cargarAlquileresDelVehiculo(id, modelo, placa) {
        // Mostrar contenedor y hacer scroll suave
        const target = $('#seccion-alquileres-integrada');
        target.html('<div class="text-center py-4"><i class="fas fa-spinner fa-spin fa-2x text-purple"></i><p class="text-muted mt-2">Cargando historial de alquileres y panel de renta...</p></div>').show();
        
        $('html, body').animate({
            scrollTop: target.offset().top - 20
        }, 600);

        // AJAX request
        $.ajax({
            url: `/vehiculos/${id}/alquileres`,
            method: 'GET',
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        }).done(function(html) {
            target.html(html);
        }).fail(function() {
            target.html('<div class="alert alert-danger"><i class="fas fa-exclamation-triangle mr-2"></i> No se pudo cargar el historial de alquileres. Por favor intente nuevamente.</div>');
        });
    }

    function reloadVehiculosTable() {
        const table = document.getElementById('example1');
        if (!table) return;

        let url = '{{ route("vehiculos.index") }}';
        let buscar = $('input[name="buscar"]').val();
        if (buscar) {
            url += `?buscar=${buscar}`;
        }

        fetch(url, {
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
        .then(response => response.text())
        .then(html => {
            const doc = new DOMParser().parseFromString(html, 'text/html');
            
            // Reemplazar la tabla
            const nuevoTbody = doc.querySelector('#example1 tbody');
            const tbodyActual = table.querySelector('tbody');
            if (nuevoTbody && tbodyActual) {
                tbodyActual.innerHTML = nuevoTbody.innerHTML;
            }

            // Reemplazar el widget de existencias consolidado
            const nuevoWidget = doc.querySelector('.card-outline.card-secondary');
            const widgetActual = document.querySelector('.card-outline.card-secondary');
            if(nuevoWidget && widgetActual) {
                widgetActual.outerHTML = nuevoWidget.outerHTML;
            }
        })
        .catch(error => console.error('Error reloading table:', error));
    }
</script>