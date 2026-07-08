<div class="row">
    <div class="col-md-12">
        <div class="card card-outline card-primary shadow-lg">
            <div class="card-header bg-light">
                <h3 class="card-title text-primary"><i class="fas fa-users mr-2"></i><b>Clientes Registrados</b></h3>
                <div class="card-tools">
                    <a href="javascript:void(0)" onclick="GoTo('{{ route('clientes.create') }}')" class="btn btn-primary btn-sm shadow">
                        <i class="fas fa-plus"></i>
                        <b>Crear Nuevo (Pantalla)</b>
                    </a>
                </div>
            </div>
            
            <div class="card-body">
                <form action="{{ route('clientes.index') }}" method="GET" class="mb-3 d-flex align-items-center" style="max-width: 500px; width: 100%;">
                    <div class="input-group" style="
                        background: rgba(255,255,255,0.05);
                        backdrop-filter: blur(12px);
                        -webkit-backdrop-filter: blur(12px);
                        border: 1px solid rgba(255,255,255,0.12);
                        border-radius: 12px;
                        overflow: hidden;
                        box-shadow: 0 4px 20px rgba(0,0,0,0.15);
                        transition: all 0.3s ease;
                        width: 100%;
                    ">
                        <div class="input-group-prepend">
                            <span class="input-group-text" style="
                                background: transparent;
                                border: none;
                                color: rgba(255,255,255,0.5);
                                padding-left: 14px;
                            "><i class="fas fa-search"></i></span>
                        </div>
                        <input type="text" name="buscar" class="form-control" style="
                            background: transparent;
                            border: none;
                            color: #fff;
                            padding: 10px 12px;
                            font-size: 0.9rem;
                            box-shadow: none !important;
                        " placeholder="Buscar por nombre, apellido, cédula o email..." value="{{ $buscar ?? '' }}">
                        <div class="input-group-append">
                            <button type="submit" style="
                                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                                border: none;
                                color: #fff;
                                padding: 8px 20px;
                                font-weight: 600;
                                font-size: 0.85rem;
                                letter-spacing: 0.5px;
                                cursor: pointer;
                                transition: all 0.3s ease;
                                text-transform: uppercase;
                            " onmouseover="this.style.background='linear-gradient(135deg, #764ba2 0%, #667eea 100%)'; this.style.boxShadow='0 4px 15px rgba(102,126,234,0.4)';"
                               onmouseout="this.style.background='linear-gradient(135deg, #667eea 0%, #764ba2 100%)'; this.style.boxShadow='none';">
                                <i class="fas fa-search mr-1"></i> Buscar
                            </button>
                        </div>
                    </div>
                </form>

                <div class="table-responsive">
                    <table id="example1" class="table table-bordered table-striped table-hover table-sm">
                        <thead class="bg-primary text-white">
                            <tr>
                                <th>Nombre Completo</th>
                                <th>Cédula</th>
                                <th>Teléfono</th>
                                <th>Email</th>
                                <th>Dirección</th>
                                <th style="width: 100px; text-align: center;">Estado</th>
                                <th style="width: 150px; text-align: center;">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if ($clientes->isEmpty())
                                <tr>
                                    <td colspan="7" class="text-center text-muted">No se encontraron clientes registrados.</td>
                                </tr>
                            @endif

                            @foreach ($clientes as $cliente)
                                <tr>
                                    <td>{{ $cliente->nombre }} {{ $cliente->apellido }}</td>
                                    <td>{{ $cliente->cedula }}</td>
                                    <td>{{ $cliente->telefono }}</td>
                                    <td>{{ $cliente->email }}</td>
                                    <td>{{ Str::limit($cliente->direccion, 50) }}</td>
                                    <td style="text-align: center;">
                                        @if ($cliente->status === 'activo')
                                            <span class="badge badge-success px-2 py-1">Activo</span>
                                        @else
                                            <span class="badge badge-danger px-2 py-1">Inactivo</span>
                                        @endif
                                    </td>
                                    <td style="text-align: center;">
                                        <!-- Botón Ver Detalles -->
                                        <button type="button" class="btn btn-info btn-xs mr-1" data-toggle="modal" data-target="#viewModal{{ $cliente->id }}" title="Ver Detalles">
                                            <i class="fas fa-eye"></i>
                                        </button>

                                        <!-- Modal Ver Detalles -->
                                        <div class="modal fade" id="viewModal{{ $cliente->id }}" tabindex="-1" role="dialog" aria-labelledby="viewModalLabel{{ $cliente->id }}" aria-hidden="true">
                                            <div class="modal-dialog" role="document">
                                                <div class="modal-content text-left">
                                                    <div class="modal-header bg-info text-white">
                                                        <h5 class="modal-title" id="viewModalLabel{{ $cliente->id }}"><i class="fas fa-user mr-2"></i>Detalles del Cliente</h5>
                                                        <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                                                            <span aria-hidden="true">&times;</span>
                                                        </button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <div class="row">
                                                            <div class="col-6 mb-2"><b>Nombre:</b> <p>{{ $cliente->nombre }}</p></div>
                                                            <div class="col-6 mb-2"><b>Apellido:</b> <p>{{ $cliente->apellido }}</p></div>
                                                            <div class="col-6 mb-2"><b>Cédula:</b> <p>{{ $cliente->cedula }}</p></div>
                                                            <div class="col-6 mb-2"><b>Teléfono:</b> <p>{{ $cliente->telefono }}</p></div>
                                                            <div class="col-12 mb-2"><b>Email:</b> <p>{{ $cliente->email }}</p></div>
                                                            <div class="col-12 mb-2"><b>Dirección:</b> <p>{{ $cliente->direccion }}</p></div>
                                                            <div class="col-6 mb-2"><b>Estado:</b> <p>
                                                                <span class="badge badge-{{ $cliente->status === 'activo' ? 'success' : 'danger' }}">{{ ucfirst($cliente->status) }}</span>
                                                            </p></div>
                                                            <div class="col-6 mb-2"><b>Creado el:</b> <p>{{ $cliente->created_at }}</p></div>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Botón Editar -->
                                        <a href="javascript:void(0)" onclick="GoTo('{{ route('clientes.edit', $cliente->id) }}')" class="btn btn-warning btn-xs mr-1" title="Editar">
                                            <i class="fas fa-edit text-white"></i>
                                        </a>

                                        <!-- Botón Eliminar -->
                                        <button type="button" class="btn btn-danger btn-xs" data-toggle="modal" data-target="#deleteModal{{ $cliente->id }}" title="Eliminar">
                                            <i class="fas fa-trash"></i>
                                        </button>

                                        <!-- Modal Confirmar Eliminación -->
                                        <div class="modal fade" id="deleteModal{{ $cliente->id }}" tabindex="-1" role="dialog" aria-labelledby="deleteModalLabel{{ $cliente->id }}" aria-hidden="true">
                                            <div class="modal-dialog" role="document">
                                                <div class="modal-content text-left">
                                                    <div class="modal-header bg-danger text-white">
                                                        <h5 class="modal-title" id="deleteModalLabel{{ $cliente->id }}"><i class="fas fa-exclamation-triangle mr-2"></i>Confirmar Eliminación</h5>
                                                        <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                                                            <span aria-hidden="true">&times;</span>
                                                        </button>
                                                    </div>
                                                    <div class="modal-body">
                                                        ¿Estás seguro de que deseas eliminar permanentemente al cliente <b>{{ $cliente->nombre }} {{ $cliente->apellido }}</b>? Esta acción no se puede deshacer.
                                                    </div>
                                                    <div class="modal-footer">
                                                        <form action="{{ route('clientes.destroy', $cliente->id) }}" method="POST">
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
                    {{ $clientes->appends(['buscar' => $buscar])->links() }}
                 </div>
            </div>
        </div>
    </div>
</div>
