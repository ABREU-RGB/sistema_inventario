<div class="row">
    <div class="col-md-12">
        <div class="card card-outline card-primary shadow-lg">
            <div class="card-header bg-light">
                <h3 class="card-title text-primary"><i class="fas fa-boxes mr-2"></i><b>Control de Inventario</b></h3>
                <div class="card-tools d-flex align-items-center">
                    <a href="{{ route('inventario.reportePDF') }}?buscar={{ $buscar ?? '' }}" target="_blank" class="btn btn-danger btn-sm shadow mr-1">
                        <i class="fas fa-file-pdf"></i>
                        <b>PDF</b>
                    </a>
                    <a href="{{ route('inventario.reporteExcel') }}?buscar={{ $buscar ?? '' }}" class="btn btn-success btn-sm shadow mr-2">
                        <i class="fas fa-file-excel"></i>
                        <b>Excel</b>
                    </a>
                    <button type="button" class="btn btn-primary btn-sm shadow" data-toggle="modal" data-target="#ajusteModal">
                        <i class="fas fa-sliders-h mr-1"></i>
                        <b>Ajuste de Stock (Entrada/Salida)</b>
                    </button>
                </div>
            </div>
            
            <div class="card-body">
                <form action="{{ route('inventario.index') }}" method="GET" class="mb-3 d-flex align-items-center" style="max-width: 500px; width: 100%;">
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
                        " placeholder="Buscar por producto, código o ubicación..." value="{{ $buscar ?? '' }}">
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
                                <th>Código Barra</th>
                                <th>Producto</th>
                                <th>Precio Unitario</th>
                                <th style="text-align: center;">Stock Actual</th>
                                <th style="width: 130px; text-align: center;">Alerta</th>
                                <th style="width: 120px; text-align: center;">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if ($inventarios->isEmpty())
                                <tr>
                                    <td colspan="6" class="text-center text-muted">No se encontraron productos en el inventario.</td>
                                </tr>
                            @endif

                            @foreach ($inventarios as $inv)
                                <tr>
                                    <td><code>{{ $inv->codigo_barra }}</code></td>
                                    <td>{{ $inv->producto_nombre }}</td>
                                    <td>${{ number_format($inv->precio, 2) }}</td>
                                    <td style="text-align: center;" class="font-weight-bold {{ $inv->stock_actual <= 0 ? 'text-danger' : 'text-success' }}">
                                        {{ $inv->stock_actual }}
                                    </td>
                                    <td style="text-align: center;">
                                        @if ($inv->stock_actual <= 0)
                                            <span class="badge badge-danger px-2 py-1">Agotado</span>
                                        @else
                                            <span class="badge badge-success px-2 py-1">Disponible</span>
                                        @endif
                                    </td>
                                    <td style="text-align: center;">
                                        <button type="button" onclick="verHistorial({{ $inv->id }})" class="btn btn-secondary btn-xs shadow-sm" title="Ver Historial de Movimientos">
                                            <i class="fas fa-history mr-1"></i> Historial
                                        </button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="d-flex justify-content-center mt-3">
                    {{ $inventarios->appends(['buscar' => $buscar])->links() }}
                </div>
            </div>
        </div>
    </div>
</div>

<!-- MODAL DE AJUSTE MANUAL DE STOCK -->
<div class="modal fade" id="ajusteModal" tabindex="-1" role="dialog" aria-labelledby="ajusteModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-md" role="document">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="ajusteModalLabel"><i class="fas fa-sliders-h mr-2"></i>Ajustar Stock de Producto</h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="ajusteForm" action="{{ route('inventario.ajustar') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="form-group">
                        <label for="producto_id">Seleccione Producto <span class="text-danger">*</span></label>
                        <select name="producto_id" id="producto_id" class="form-control select2" required style="width: 100%;">
                            <option value="" disabled selected>Seleccione producto...</option>
                            @foreach ($productos as $prod)
                                <option value="{{ $prod->id_producto }}">{{ $prod->nombre }} (Cód: {{ $prod->codigo_barra }})</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="row">
                        <div class="col-md-4 form-group">
                            <label for="tipo_movimiento">Movimiento <span class="text-danger">*</span></label>
                            <select name="tipo_movimiento" id="tipo_movimiento" class="form-control" required>
                                <option value="entrada" selected>Entrada (+)</option>
                                <option value="salida">Salida (-)</option>
                            </select>
                        </div>
                        <div class="col-md-4 form-group">
                            <label for="cantidad">Cantidad <span class="text-danger">*</span></label>
                            <input type="number" name="cantidad" id="cantidad" class="form-control" min="1" placeholder="Ej. 10" required>
                        </div>
                        <div class="col-md-4 form-group">
                            <label for="fecha">Fecha <span class="text-danger">*</span></label>
                            <input type="date" name="fecha" id="fecha" class="form-control" value="{{ date('Y-m-d') }}" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="observacion">Observación</label>
                        <textarea name="observacion" id="observacion" class="form-control" rows="2" placeholder="Motivo del ajuste manual..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary"><i class="fas fa-save mr-1"></i> Registrar Ajuste</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- MODAL DE HISTORIAL DE MOVIMIENTOS -->
<div class="modal fade" id="historialModal" tabindex="-1" role="dialog" aria-labelledby="historialModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content">
            <div class="modal-header bg-dark text-white">
                <h5 class="modal-title" id="historialModalLabel">
                    <i class="fas fa-history mr-2"></i>Historial de Movimientos: 
                    <span id="historialProductoNombre" class="font-weight-bold"></span> 
                    (<span id="historialProductoCodigo" class="text-muted small"></span>)
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body" id="historialModalBody">
                <!-- Se carga con AJAX -->
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
            </div>
        </div>
    </div>
</div>
