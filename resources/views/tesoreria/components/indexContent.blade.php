<div class="row mb-3">
    <!-- Card Banesco -->
    <div class="col-md-4">
        <a href="javascript:void(0)" onclick="GoTo('{{ route('tesoreria.index') }}?banco=Banesco')" class="text-decoration-none">
            <div class="small-box shadow-lg {{ $bancoSeleccionado === 'Banesco' ? 'bg-primary' : 'bg-dark' }} border" style="transition: all 0.3s ease; border-color: {{ $bancoSeleccionado === 'Banesco' ? '#007bff' : '#4b545c' }} !important; border-radius: .5rem;">
                <div class="inner p-3">
                    <h3>${{ number_format($balanceBanesco, 2) }}</h3>
                    <p class="font-weight-bold mb-0"><i class="fas fa-university mr-1"></i> Banco Banesco</p>
                </div>
                <div class="icon">
                    <i class="fas fa-university text-light" style="opacity: 0.15;"></i>
                </div>
                <span class="small-box-footer py-2">Ver transacciones <i class="fas fa-arrow-circle-right"></i></span>
            </div>
        </a>
    </div>

    <!-- Card Banco de Venezuela -->
    <div class="col-md-4">
        <a href="javascript:void(0)" onclick="GoTo('{{ route('tesoreria.index') }}?banco=Banco+de+Venezuela')" class="text-decoration-none">
            <div class="small-box shadow-lg {{ $bancoSeleccionado === 'Banco de Venezuela' ? 'bg-primary' : 'bg-dark' }} border" style="transition: all 0.3s ease; border-color: {{ $bancoSeleccionado === 'Banco de Venezuela' ? '#007bff' : '#4b545c' }} !important; border-radius: .5rem;">
                <div class="inner p-3">
                    <h3>${{ number_format($balanceVenezuela, 2) }}</h3>
                    <p class="font-weight-bold mb-0"><i class="fas fa-university mr-1"></i> Banco de Venezuela</p>
                </div>
                <div class="icon">
                    <i class="fas fa-university text-light" style="opacity: 0.15;"></i>
                </div>
                <span class="small-box-footer py-2">Ver transacciones <i class="fas fa-arrow-circle-right"></i></span>
            </div>
        </a>
    </div>

    <!-- Card Caja General / Efectivo -->
    <div class="col-md-4">
        <a href="javascript:void(0)" onclick="GoTo('{{ route('tesoreria.index') }}?banco=Caja+General')" class="text-decoration-none">
            <div class="small-box shadow-lg {{ $bancoSeleccionado === 'Caja General' ? 'bg-primary' : 'bg-dark' }} border" style="transition: all 0.3s ease; border-color: {{ $bancoSeleccionado === 'Caja General' ? '#007bff' : '#4b545c' }} !important; border-radius: .5rem;">
                <div class="inner p-3">
                    <h3>${{ number_format($balanceCaja, 2) }}</h3>
                    <p class="font-weight-bold mb-0"><i class="fas fa-wallet mr-1"></i> Caja General (Efectivo/Otro)</p>
                </div>
                <div class="icon">
                    <i class="fas fa-wallet text-light" style="opacity: 0.15;"></i>
                </div>
                <span class="small-box-footer py-2">Ver transacciones <i class="fas fa-arrow-circle-right"></i></span>
            </div>
        </a>
    </div>
</div>

@if (!$bancoSeleccionado)
    <div class="row">
        <div class="col-md-12">
            <div class="card shadow-lg card-outline card-primary">
                <div class="card-body text-center py-5">
                    <i class="fas fa-university text-muted fa-4x mb-3"></i>
                    <h4>Seleccione una Cuenta para Consultar</h4>
                    <p class="text-muted" style="max-width: 600px; margin: 0 auto;">Por favor, haga clic en una de las cajas de arriba (Banco Banesco, Banco de Venezuela o Caja General) para visualizar las transacciones relacionadas con esa cuenta.</p>
                    <div class="mt-4">
                        <button type="button" class="btn btn-primary shadow" data-toggle="modal" data-target="#createModal">
                            <i class="fas fa-plus mr-1"></i>
                            <b>Registrar Movimiento Manual</b>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
@else
    <div class="row">
        <div class="col-md-12">
            <div class="card card-outline card-primary shadow-lg">
                <div class="card-header bg-light">
                    <h3 class="card-title text-primary">
                        <i class="fas fa-list-ol mr-2"></i>
                        <b>Libro Mayor de Transacciones: {{ $bancoSeleccionado }}</b>
                    </h3>
                    <div class="card-tools d-flex align-items-center">
                        <button type="button" class="btn btn-info btn-sm shadow mr-1" data-toggle="modal" data-target="#filterModal" title="Filtrar por fecha">
                            <i class="fas fa-calendar-alt"></i> Filtrar Fechas
                        </button>
                        <a onclick="window.generarPDFTesoreria(event)" class="btn btn-danger btn-sm shadow mr-1">
                            <i class="fas fa-file-pdf"></i> PDF
                        </a>
                        <a onclick="window.generarExcelTesoreria(event)" class="btn btn-success btn-sm shadow mr-2">
                            <i class="fas fa-file-excel"></i> Excel
                        </a>
                        <button type="button" class="btn btn-primary btn-sm shadow" data-toggle="modal" data-target="#createModal">
                            <i class="fas fa-plus mr-1"></i>
                            <b>Registrar Movimiento Manual</b>
                        </button>
                    </div>
                </div>
                
                <div class="card-body">
                    <form action="{{ route('tesoreria.index') }}" method="GET" class="mb-3 d-flex align-items-center" style="max-width: 500px;">
                        <input type="hidden" name="banco" value="{{ $bancoSeleccionado }}">
                        <div class="input-group" style="
                            background: rgba(255,255,255,0.05);
                            backdrop-filter: blur(12px);
                            -webkit-backdrop-filter: blur(12px);
                            border: 1px solid rgba(255,255,255,0.12);
                            border-radius: 12px;
                            overflow: hidden;
                            box-shadow: 0 4px 20px rgba(0,0,0,0.15);
                            transition: all 0.3s ease;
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
                            " placeholder="Buscar por concepto, método o descripción..." value="{{ $buscar ?? '' }}">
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
                                    <th>Fecha</th>
                                    <th>Concepto</th>
                                    <th>Cliente</th>
                                    <th>Tipo</th>
                                    <th>Método de Pago</th>
                                    <th>Cuenta Destino</th>
                                    <th>Factura Relacionada</th>
                                    <th style="text-align:center;">Acciones</th>
                                    <th style="text-align: right;">Saldo Anterior</th>
                                    <th style="text-align: right;">Movimiento</th>
                                    <th style="text-align: right;">Saldo Final</th>
                                    <th>Detalle/Descripción</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if ($movimientos->isEmpty())
                                    <tr>
                                        <td colspan="12" class="text-center text-muted">No se encontraron movimientos financieros para esta cuenta.</td>
                                    </tr>
                                @endif

                                @foreach ($movimientos as $mov)
                                    <tr>
                                        <td>{{ $mov->fecha }}</td>
                                        <td><b>{{ $mov->concepto }}</b></td>
                                        <td>
                                            @if ($mov->cliente_nombre)
                                                <span class="badge badge-light border px-2 py-1" style="font-size: 0.85em;">
                                                    <i class="fas fa-user mr-1 text-primary"></i>{{ $mov->cliente_nombre }} {{ $mov->cliente_apellido }}
                                                </span>
                                            @else
                                                <span class="text-muted">— Manual —</span>
                                            @endif
                                        </td>
                                        <td style="text-align: center;">
                                            @if ($mov->tipo_movimiento === 'ingreso')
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
                                                $iconClass = $metodoPagoIcons[strtolower($mov->metodo_pago)] ?? 'fas fa-coins text-muted';
                                            @endphp
                                            <span class="badge badge-outline border px-2 py-1" style="font-size: 0.85em;">
                                                <i class="{{ $iconClass }} mr-1"></i>{{ ucfirst($mov->metodo_pago) }}
                                            </span>
                                        </td>
                                        <td style="text-align: center;">
                                            @if ($mov->banco)
                                                <span class="badge badge-info px-2 py-1" style="font-size: 0.85em;">
                                                    <i class="fas fa-university mr-1"></i>{{ $mov->banco }}
                                                </span>
                                            @else
                                                <span class="badge badge-success px-2 py-1" style="font-size: 0.85em;">
                                                    <i class="fas fa-cash-register mr-1"></i>Caja General
                                                </span>
                                            @endif
                                        </td>
                                        <td style="text-align: center;">
                                            @if ($mov->factura_id)
                                                <span class="badge badge-info px-2 py-1"><i class="fas fa-file-invoice mr-1"></i>{{ $mov->numero_factura }}</span>
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                        <td style="text-align: center;">
                                            @if ($mov->factura_id)
                                                <div class="btn-group" role="group" aria-label="Acciones factura">
                                                    <a href="{{ route('facturas.show', $mov->factura_id) }}" class="btn btn-xs btn-info shadow-sm" title="Ver factura"><i class="fas fa-eye"></i></a>
                                                    <a href="{{ route('facturas.edit', $mov->factura_id) }}" class="btn btn-xs btn-warning shadow-sm" title="Editar factura"><i class="fas fa-edit"></i></a>
                                                    <form action="{{ route('facturas.destroy', $mov->factura_id) }}" method="POST" style="display:inline-block;" onsubmit="return confirm('¿Confirmar eliminación de la factura?');">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-xs btn-danger shadow-sm" title="Eliminar factura"><i class="fas fa-trash-alt"></i></button>
                                                    </form>
                                                </div>
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                        <td style="text-align: right;">${{ number_format($mov->saldo_anterior, 2) }}</td>
                                        <td style="text-align: right;" class="font-weight-bold text-{{ $mov->tipo_movimiento === 'ingreso' ? 'success' : 'danger' }}">
                                            {{ $mov->tipo_movimiento === 'ingreso' ? '+' : '-' }}${{ number_format($mov->movimiento, 2) }}
                                        </td>
                                        <td style="text-align: right;" class="font-weight-bold">${{ number_format($mov->saldo_final, 2) }}</td>
                                        <td>{{ $mov->descripcion }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="d-flex justify-content-center mt-3">
                        {{ $movimientos->appends(['buscar' => $buscar, 'banco' => $bancoSeleccionado])->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
@endif

<!-- MODAL REGISTRAR MOVIMIENTO MANUAL -->
<div class="modal fade" id="createModal" tabindex="-1" role="dialog" aria-labelledby="createModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-md" role="document">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="createModalLabel"><i class="fas fa-cash-register mr-2"></i>Registrar Movimiento Manual</h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="createForm" action="{{ route('tesoreria.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="form-group">
                        <label for="concepto">Concepto <span class="text-danger">*</span></label>
                        <input type="text" name="concepto" id="concepto" class="form-control" placeholder="Ej. Pago de Alquiler de local, Venta Extra" required>
                    </div>

                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label for="tipo">Tipo Movimiento <span class="text-danger">*</span></label>
                            <select name="tipo" id="tipo" class="form-control" required>
                                <option value="ingreso">Ingreso (+)</option>
                                <option value="egreso">Egreso (-) / Gasto</option>
                            </select>
                        </div>
                        <div class="col-md-6 form-group">
                            <label for="monto">Monto ($) <span class="text-danger">*</span></label>
                            <input type="number" step="0.01" name="monto" id="monto" class="form-control" min="0.01" placeholder="0.00" required>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label for="fecha">Fecha <span class="text-danger">*</span></label>
                            <input type="date" name="fecha" id="fecha" class="form-control" value="{{ date('Y-m-d') }}" required>
                        </div>
                        <div class="col-md-6 form-group">
                            <label for="metodo_pago">Método de Pago <span class="text-danger">*</span></label>
                            <select name="metodo_pago" id="metodo_pago" class="form-control" required>
                                <option value="efectivo" selected>Efectivo</option>
                                <option value="tarjeta">Tarjeta de Crédito/Débito</option>
                                <option value="transferencia">Transferencia Bancaria</option>
                                <option value="cheque">Cheque</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="manual_banco">Banco Asociado</label>
                        <select name="banco" id="manual_banco" class="form-control">
                            <option value="">Ninguno (Caja General / Efectivo)</option>
                            <option value="Banesco">Banco Banesco</option>
                            <option value="Banco de Venezuela">Banco de Venezuela</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="descripcion">Descripción</label>
                        <textarea name="descripcion" id="descripcion" class="form-control" rows="2" placeholder="Notas adicionales..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary"><i class="fas fa-save mr-1"></i> Registrar Movimiento</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- MODAL: FILTRADO POR FECHAS --}}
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
                    <label class="font-weight-bold">Fecha de inicio</label>
                    <input type="date" class="form-control" id="rep_fecha_inicio" value="{{ $fecha_inicio ?? '' }}" required>
                </div>
                <div class="form-group">
                    <label class="font-weight-bold">Fecha de fin</label>
                    <input type="date" class="form-control" id="rep_fecha_fin" value="{{ $fecha_fin ?? '' }}" required>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                <button class="btn btn-primary" onclick="window.filtrarTablaTesoreria()">Aplicar Filtro</button>
            </div>
        </div>
    </div>
</div>
