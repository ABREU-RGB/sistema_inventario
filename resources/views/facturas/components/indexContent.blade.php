<div class="row">
    <div class="col-md-12">
        <div class="card card-outline card-primary shadow-lg">
            <div class="card-header bg-light">
                <h3 class="card-title text-primary"><i class="fas fa-file-invoice-dollar mr-2"></i><b>Control de Facturación</b></h3>
                <div class="card-tools d-flex align-items-center">
                    <button type="button" class="btn btn-info btn-sm shadow mr-1" data-toggle="modal" data-target="#filterModal" title="Filtrar por fecha">
                        <i class="fas fa-calendar-alt"></i> Filtrar Fechas
                    </button>
                    <a onclick="window.generarPDFFacturas(event)" class="btn btn-danger btn-sm shadow mr-1">
                        <i class="fas fa-file-pdf"></i> PDF
                    </a>
                    <a onclick="window.generarExcelFacturas(event)" class="btn btn-success btn-sm shadow mr-2">
                        <i class="fas fa-file-excel"></i> Excel
                    </a>
                    <a href="javascript:void(0)" onclick="GoTo('{{ route('facturas.create') }}')" class="btn btn-primary btn-sm shadow">
                        <i class="fas fa-plus mr-1"></i>
                        <b>Nueva Factura</b>
                    </a>
                </div>
            </div>
            
            <div class="card-body">
                <form action="{{ route('facturas.index') }}" method="GET" class="mb-3 d-flex align-items-center" style="max-width: 500px; width: 100%;">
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
                        " placeholder="Buscar por nº factura, cliente o cédula..." value="{{ $buscar ?? '' }}">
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
                                <th>Factura Nº</th>
                                <th>Cliente</th>
                                <th>Cédula</th>
                                <th>Condición</th>
                                <th>Fecha</th>
                                <th style="text-align: right;">Subtotal</th>
                                <th style="text-align: right;">IVA (16%)</th>
                                <th style="text-align: right;">Total General</th>
                                <th style="width: 100px; text-align: center;">Estado</th>
                                <th style="width: 150px; text-align: center;">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if ($facturas->isEmpty())
                                <tr>
                                    <td colspan="10" class="text-center text-muted">No se encontraron facturas registradas.</td>
                                </tr>
                            @endif

                            @foreach ($facturas as $fact)
                                <tr>
                                    <td><b>{{ $fact->numero_factura }}</b></td>
                                    <td>{{ $fact->cliente_nombre }} {{ $fact->cliente_apellido }}</td>
                                    <td>{{ $fact->cedula }}</td>
                                    <td><span class="badge badge-light border">{{ strtoupper($fact->tipo) }}</span></td>
                                    <td>{{ $fact->fecha }}</td>
                                    <td style="text-align: right;">${{ number_format($fact->subtotal, 2) }}</td>
                                    <td style="text-align: right;">${{ number_format($fact->impuesto, 2) }}</td>
                                    <td style="text-align: right;" class="font-weight-bold text-success">${{ number_format($fact->total, 2) }}</td>
                                    <td style="text-align: center;">
                                        @if ($fact->estado === 'pagada')
                                            <span class="badge badge-success px-2 py-1">Pagada</span>
                                        @elseif ($fact->estado === 'anulada')
                                            <span class="badge badge-danger px-2 py-1">Anulada</span>
                                        @else
                                            <span class="badge badge-warning px-2 py-1">Pendiente</span>
                                        @endif
                                    </td>
                                    <td style="text-align: center;">
                                        <!-- Botón Ver Detalles -->
                                        <button type="button" onclick="verDetallesFactura({{ $fact->id }})" class="btn btn-info btn-xs shadow-sm mr-1" title="Ver Detalles de la Factura">
                                            <i class="fas fa-eye mr-1"></i> Ver
                                        </button>

                                        <!-- Botón Imprimir PDF -->
                                        <a href="{{ route('facturas.reporteFacturaPDF', $fact->id) }}" target="_blank" class="btn btn-danger btn-xs shadow-sm mr-1" title="Imprimir PDF de Factura">
                                            <i class="fas fa-file-pdf mr-1"></i> PDF
                                        </a>

                                        <a href="{{ route('facturas.edit', $fact->id) }}" class="btn btn-warning btn-xs shadow-sm mr-1" title="Editar Factura">
                                            <i class="fas fa-edit mr-1"></i> Editar
                                        </a>

                                        <!-- Botón Anular -->
                                        @if ($fact->estado !== 'anulada')
                                            <button type="button" onclick="anularFactura({{ $fact->id }}, '{{ $fact->numero_factura }}')" class="btn btn-danger btn-xs shadow-sm" title="Anular Factura">
                                                <i class="fas fa-ban mr-1"></i> Anular
                                            </button>
                                        @else
                                            <button type="button" class="btn btn-danger btn-xs disabled" disabled title="Factura ya Anulada">
                                                <i class="fas fa-ban mr-1"></i> Anulada
                                            </button>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="d-flex justify-content-center mt-3">
                    {{ $facturas->appends(['buscar' => $buscar])->links() }}
                </div>
            </div>
        </div>
    </div>
</div>

<!-- MODAL VER DETALLES DE FACTURA -->
<div class="modal fade" id="detalleModal" tabindex="-1" role="dialog" aria-labelledby="detalleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="detalleModalLabel"><i class="fas fa-file-invoice-dollar mr-2"></i>Detalle de Factura</h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body" id="detalleModalBody">
                <!-- Se carga con AJAX -->
            </div>
            <div class="modal-footer">
                <a id="btnImprimirFacturaPDF" href="#" target="_blank" class="btn btn-danger shadow-sm"><i class="fas fa-file-pdf mr-1"></i>Imprimir PDF</a>
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
            </div>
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
                <button class="btn btn-primary" onclick="window.filtrarTablaFacturas()">Aplicar Filtro</button>
            </div>
        </div>
    </div>
</div>
