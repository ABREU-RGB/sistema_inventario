<div class="row">
    <div class="col-md-12">
        <div class="card card-outline card-primary shadow-lg">
            <div class="card-header bg-light">
                <h3 class="card-title text-primary"><i class="fas fa-box mr-2"></i><b>Catálogo de Productos</b></h3>
                <div class="card-tools d-flex align-items-center">
                    <a href="{{ route('productos.reportePDF') }}?buscar={{ $buscar ?? '' }}" target="_blank" class="btn btn-danger btn-sm shadow mr-1">
                        <i class="fas fa-file-pdf"></i>
                        <b>PDF</b>
                    </a>
                    <a href="{{ route('productos.reporteExcel') }}?buscar={{ $buscar ?? '' }}" class="btn btn-success btn-sm shadow mr-2">
                        <i class="fas fa-file-excel"></i>
                        <b>Excel</b>
                    </a>
                    <a href="javascript:void(0)" onclick="GoTo('{{ route('productos.create') }}')" class="btn btn-primary btn-sm shadow mr-1">
                        <i class="fas fa-plus"></i>
                        <b>Crear Nuevo (Pantalla)</b>
                    </a>
                    <button type="button" class="btn btn-primary btn-sm shadow" data-toggle="modal" data-target="#createModal">
                        <i class="fas fa-plus"></i>
                        <b>Crear Nuevo (Modal)</b>
                    </button>
                </div>
            </div>
            
            <div class="card-body">
                <form action="{{ route('productos.index') }}" method="GET" class="mb-3 d-flex" style="max-width: 450px;">
                    <input type="text" name="buscar" class="form-control mr-2"
                        placeholder="Buscar por nombre, código de barra, marca o categoría..." value="{{ $buscar ?? '' }}">
                    <button type="submit" class="btn btn-primary"><i class="fas fa-search mr-1"></i> Buscar</button>
                </form>

                <div class="table-responsive">
                    <table id="example1" class="table table-bordered table-striped table-hover table-sm">
                        <thead class="bg-primary text-white">
                            <tr>
                                <th>Código Barra</th>
                                <th>Nombre</th>
                                <th>Marca</th>
                                <th>Categoría</th>
                                <th>Talla</th>
                                <th>Color</th>
                                <th>Precio</th>
                                <th style="width: 100px; text-align: center;">Stock Actual</th>
                                <th style="width: 100px; text-align: center;">Stock Mínimo</th>
                                <th style="width: 100px; text-align: center;">Estado</th>
                                <th style="width: 150px; text-align: center;">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if ($productos->isEmpty())
                                <tr>
                                    <td colspan="11" class="text-center text-muted">No se encontraron productos registrados.</td>
                                </tr>
                            @endif

                            @foreach ($productos as $producto)
                                <tr>
                                    <td><code>{{ $producto->codigo_barra }}</code></td>
                                    <td>{{ $producto->nombre }}</td>
                                    <td>{{ $producto->marca }}</td>
                                    <td>{{ $producto->categoria }}</td>
                                    <td style="text-align: center;">{{ $producto->talla ?: '-' }}</td>
                                    <td>{{ $producto->color ?: '-' }}</td>
                                    <td><b>${{ number_format($producto->precio, 2) }}</b></td>
                                    <td style="text-align: center;" class="font-weight-bold {{ $producto->stock_actual <= $producto->stock_minimo ? 'text-danger' : 'text-success' }}">
                                        {{ $producto->stock_actual ?? 0 }}
                                    </td>
                                    <td style="text-align: center;">{{ $producto->stock_minimo ?? 0 }}</td>
                                    <td style="text-align: center;">
                                        @if ($producto->estatus == 1)
                                            <span class="badge badge-success px-2 py-1">Disponible</span>
                                        @else
                                            <span class="badge badge-danger px-2 py-1">Descontinuado</span>
                                        @endif
                                    </td>
                                    <td style="text-align: center;">
                                        <!-- Botón Ver Detalles -->
                                        <button type="button" class="btn btn-info btn-xs mr-1" data-toggle="modal" data-target="#viewModal{{ $producto->id_producto }}" title="Ver Detalles">
                                            <i class="fas fa-eye"></i>
                                        </button>

                                        <!-- Modal Ver Detalles -->
                                        <div class="modal fade" id="viewModal{{ $producto->id_producto }}" tabindex="-1" role="dialog" aria-labelledby="viewModalLabel{{ $producto->id_producto }}" aria-hidden="true">
                                            <div class="modal-dialog" role="document">
                                                <div class="modal-content text-left">
                                                    <div class="modal-header bg-info text-white">
                                                        <h5 class="modal-title" id="viewModalLabel{{ $producto->id_producto }}"><i class="fas fa-box mr-2"></i>Detalles del Producto</h5>
                                                        <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                                                            <span aria-hidden="true">&times;</span>
                                                        </button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <div class="row">
                                                            <div class="col-6 mb-2"><b>Nombre:</b> <p>{{ $producto->nombre }}</p></div>
                                                            <div class="col-6 mb-2"><b>Código Barra:</b> <p><code>{{ $producto->codigo_barra }}</code></p></div>
                                                            <div class="col-6 mb-2"><b>Marca:</b> <p>{{ $producto->marca }}</p></div>
                                                            <div class="col-6 mb-2"><b>Categoría:</b> <p>{{ $producto->categoria }}</p></div>
                                                            <div class="col-6 mb-2"><b>Talla:</b> <p>{{ $producto->talla ?: '-' }}</p></div>
                                                            <div class="col-6 mb-2"><b>Color:</b> <p>{{ $producto->color ?: '-' }}</p></div>
                                                            <div class="col-6 mb-2"><b>Precio:</b> <p>${{ number_format($producto->precio, 2) }}</p></div>
                                                            <div class="col-6 mb-2"><b>Estado:</b> <p>
                                                                <span class="badge badge-{{ $producto->estatus == 1 ? 'success' : 'danger' }}">{{ $producto->estatus == 1 ? 'Disponible' : 'Descontinuado' }}</span>
                                                            </p></div>
                                                            <div class="col-6 mb-2"><b>Creado el:</b> <p>{{ $producto->created_at }}</p></div>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Botón Editar -->
                                        <a href="javascript:void(0)" onclick="GoTo('{{ route('productos.edit', $producto->id_producto) }}')" class="btn btn-warning btn-xs mr-1" title="Editar">
                                            <i class="fas fa-edit text-white"></i>
                                        </a>

                                        <!-- Botón Eliminar -->
                                        <button type="button" class="btn btn-danger btn-xs" data-toggle="modal" data-target="#deleteModal{{ $producto->id_producto }}" title="Eliminar">
                                            <i class="fas fa-trash"></i>
                                        </button>

                                        <!-- Modal Confirmar Eliminación -->
                                        <div class="modal fade" id="deleteModal{{ $producto->id_producto }}" tabindex="-1" role="dialog" aria-labelledby="deleteModalLabel{{ $producto->id_producto }}" aria-hidden="true">
                                            <div class="modal-dialog" role="document">
                                                <div class="modal-content text-left">
                                                    <div class="modal-header bg-danger text-white">
                                                        <h5 class="modal-title" id="deleteModalLabel{{ $producto->id_producto }}"><i class="fas fa-exclamation-triangle mr-2"></i>Confirmar Eliminación</h5>
                                                        <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                                                            <span aria-hidden="true">&times;</span>
                                                        </button>
                                                    </div>
                                                    <div class="modal-body">
                                                        ¿Estás seguro de que deseas eliminar permanentemente el producto <b>{{ $producto->nombre }}</b>? Esta acción no se puede deshacer.
                                                    </div>
                                                    <div class="modal-footer">
                                                        <form action="{{ route('productos.destroy', $producto->id_producto) }}" method="POST">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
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
                </div>

                <div class="d-flex justify-content-center mt-3">
                    {{ $productos->appends(['buscar' => $buscar])->links() }}
                </div>
            </div>
        </div>
    </div>
</div>

@include('productos.components.createModal')
