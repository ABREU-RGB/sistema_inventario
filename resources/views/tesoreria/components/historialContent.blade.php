<div class="row">
    <div class="col-md-12">
        <div class="card card-outline card-primary shadow-lg">
            <div class="card-header bg-light">
                <h3 class="card-title text-primary"><i class="fas fa-history mr-2"></i><b>Historial de Transacciones Detallado</b></h3>
                <div class="card-tools d-flex align-items-center">
                    <!-- Filtro de Clientes -->
                    <div class="mr-2" style="min-width: 250px;">
                        <select id="filtro_cliente" class="form-control form-control-sm">
                            <option value="">-- Todos los Clientes --</option>
                            @foreach ($clientes as $cli)
                                <option value="{{ $cli->id }}" {{ isset($clienteId) && $clienteId == $cli->id ? 'selected' : '' }}>
                                    {{ $cli->nombre }} {{ $cli->apellido }} (Céd: {{ $cli->cedula }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <button type="button" class="btn btn-info btn-sm shadow mr-2" data-toggle="modal" data-target="#filterHistorialModal" title="Filtrar por fecha">
                        <i class="fas fa-calendar-alt"></i> Filtrar Fechas
                    </button>

                    <button type="button" class="btn btn-danger btn-sm shadow mr-2" onclick="generarPDFHistorial()" title="Generar reporte PDF con filtros actuales">
                        <i class="fas fa-file-pdf"></i> Reporte PDF
                    </button>

                    <button type="button" class="btn btn-secondary btn-sm shadow" onclick="aplicarFiltros()">
                        <i class="fas fa-sync-alt"></i> Recargar
                    </button>
                </div>
            </div>
            
            <div class="card-body">
                <!-- Buscador rápido -->
                <div class="row mb-3">
                    <div class="col-md-6">
                        <form onsubmit="event.preventDefault(); aplicarFiltros();" class="d-flex align-items-center" style="max-width: 500px; width: 100%;">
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
                                <input type="text" name="buscar" id="hist_buscar" class="form-control" style="
                                    background: transparent;
                                    border: none;
                                    color: #fff;
                                    padding: 10px 12px;
                                    font-size: 0.9rem;
                                    box-shadow: none !important;
                                " placeholder="Buscar por concepto, método, cédula o factura..." value="{{ $buscar ?? '' }}">
                                <div class="input-group-append">
                                    <button type="button" onclick="aplicarFiltros()" style="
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
                    </div>
                    @if (isset($clienteSeleccionado) && $clienteSeleccionado)
                        <div class="col-md-6 text-right">
                            <span class="badge badge-info p-2" style="font-size: 0.9em;">
                                <i class="fas fa-user-circle mr-1"></i> Transacciones de: <b>{{ $clienteSeleccionado->nombre }} {{ $clienteSeleccionado->apellido }}</b>
                            </span>
                        </div>
                    @endif
                </div>

                <div class="table-responsive">
                    <table id="example2" class="table table-bordered table-striped table-hover table-sm">
                        <thead class="bg-primary text-white">
                            <tr>
                                <th>Fecha</th>
                                <th>Concepto</th>
                                <th>Cliente</th>
                                <th>Tipo</th>
                                <th>Método de Pago</th>
                                <th>Cuenta Destino</th>
                                <th>Factura Relacionada</th>
                                <th style="text-align: right;">Monto</th>
                                <th style="text-align: center;">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if ($transacciones->isEmpty())
                                <tr>
                                    <td colspan="9" class="text-center text-muted py-3">No se encontraron transacciones con los criterios seleccionados.</td>
                                </tr>
                            @endif

                            @foreach ($transacciones as $trans)
                                <tr>
                                    <td>{{ $trans->fecha }}</td>
                                    <td><b>{{ $trans->concepto }}</b></td>
                                    <td>
                                        @if ($trans->cliente_nombre)
                                            <span class="badge badge-light border px-2 py-1" style="font-size: 0.85em;">
                                                <i class="fas fa-user mr-1 text-primary"></i>{{ $trans->cliente_nombre }} {{ $trans->cliente_apellido }}
                                            </span>
                                        @else
                                            <span class="text-muted">— Manual —</span>
                                        @endif
                                    </td>
                                    <td style="text-align: center;">
                                        @if ($trans->tipo_movimiento === 'ingreso')
                                            <span class="badge badge-success px-2 py-1"><i class="fas fa-arrow-up mr-1"></i>Ingreso</span>
                                        @else
                                            <span class="badge badge-danger px-2 py-1"><i class="fas fa-arrow-down mr-1"></i>Egreso</span>
                                        @endif
                                    </td>
                                    <td>
                                        @php
                                            $metodoPagoIcons = [
                                                'efectivo' => 'fas fa-money-bill-wave text-success',
                                                'transferencia' => 'fas fa-exchange-alt text-info',
                                                'tarjeta' => 'fas fa-credit-card text-warning',
                                                'cheque' => 'fas fa-money-check text-secondary',
                                            ];
                                            $iconClass = $metodoPagoIcons[strtolower($trans->metodo_pago)] ?? 'fas fa-coins text-muted';
                                        @endphp
                                        <span class="badge badge-outline border px-2 py-1" style="font-size: 0.85em;">
                                            <i class="{{ $iconClass }} mr-1"></i>{{ ucfirst($trans->metodo_pago) }}
                                        </span>
                                    </td>
                                    <td style="text-align: center;">
                                        @if ($trans->tipo_movimiento === 'ingreso')
                                            @php
                                                $cuentaDestino = match(strtolower($trans->metodo_pago)) {
                                                    'efectivo' => ['Caja General', 'fas fa-cash-register', 'badge-success'],
                                                    'transferencia' => ['Cuenta Bancaria', 'fas fa-university', 'badge-info'],
                                                    'tarjeta' => ['Cuenta Bancaria', 'fas fa-university', 'badge-info'],
                                                    'cheque' => ['Cuenta Bancaria', 'fas fa-university', 'badge-info'],
                                                    default => ['Caja General', 'fas fa-wallet', 'badge-secondary'],
                                                };
                                            @endphp
                                            <span class="badge {{ $cuentaDestino[2] }} px-2 py-1" style="font-size: 0.85em;">
                                                <i class="{{ $cuentaDestino[1] }} mr-1"></i>{{ $cuentaDestino[0] }}
                                            </span>
                                        @else
                                            <span class="text-muted">—</span>
                                        @endif
                                    </td>
                                    <td style="text-align: center;">
                                        @if ($trans->factura_id)
                                            <span class="badge badge-info px-2 py-1"><i class="fas fa-file-invoice mr-1"></i>{{ $trans->numero_factura }}</span>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td style="text-align: right;" class="font-weight-bold text-{{ $trans->tipo_movimiento === 'ingreso' ? 'success' : 'danger' }}">
                                        {{ $trans->tipo_movimiento === 'ingreso' ? '+' : '-' }}${{ number_format($trans->movimiento, 2) }}
                                    </td>
                                    <td style="text-align: center;">
                                        <button type="button" class="btn btn-xs btn-primary shadow-sm" onclick="verDetalleTransaccion({{ $trans->id }})" title="Ver detalles y productos">
                                            <i class="fas fa-eye mr-1"></i> Ver Detalles
                                        </button>
                                        @if ($trans->factura_id)
                                            <div class="btn-group ml-1" role="group" aria-label="Acciones factura">
                                                <a href="{{ route('facturas.show', $trans->factura_id) }}" class="btn btn-xs btn-info shadow-sm" title="Ver factura"><i class="fas fa-file-invoice mr-1"></i></a>
                                                <a href="{{ route('facturas.edit', $trans->factura_id) }}" class="btn btn-xs btn-warning shadow-sm" title="Editar factura"><i class="fas fa-edit mr-1"></i></a>
                                                <form action="{{ route('facturas.destroy', $trans->factura_id) }}" method="POST" style="display:inline-block;" onsubmit="return confirm('¿Confirmar eliminación de la factura?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-xs btn-danger shadow-sm" title="Eliminar factura"><i class="fas fa-trash-alt"></i></button>
                                                </form>
                                            </div>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="d-flex justify-content-center mt-3">
                    {{ $transacciones->appends(['buscar' => $buscar, 'cliente_id' => $clienteId, 'fecha_inicio' => $fecha_inicio, 'fecha_fin' => $fecha_fin])->links() }}
                </div>
            </div>
        </div>
    </div>
</div>

<!-- MODAL: DETALLES DE TRANSACCIÓN -->
<div class="modal fade" id="detalleTransaccionModal" tabindex="-1" role="dialog" aria-labelledby="detalleTransaccionModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="detalleTransaccionModalLabel"><i class="fas fa-receipt mr-2"></i>Detalle de Transacción y Productos Adquiridos</h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body" id="detalleTransaccionBody">
                <!-- Se llena mediante AJAX -->
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
            </div>
        </div>
    </div>
</div>

{{-- MODAL: FILTRADO POR FECHAS --}}
<div class="modal fade" id="filterHistorialModal" tabindex="-1" role="dialog" aria-labelledby="filterHistorialModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="filterHistorialModalLabel">
                    <i class="fas fa-filter mr-2"></i>Filtrar por rango de fechas
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <label class="font-weight-bold">Fecha de inicio</label>
                    <input type="date" class="form-control" id="hist_fecha_inicio" value="{{ $fecha_inicio ?? '' }}" required>
                </div>
                <div class="form-group">
                    <label class="font-weight-bold">Fecha de fin</label>
                    <input type="date" class="form-control" id="hist_fecha_fin" value="{{ $fecha_fin ?? '' }}" required>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                <button class="btn btn-primary" onclick="window.filtrarHistorial()">Aplicar Filtro</button>
            </div>
        </div>
    </div>
</div>
