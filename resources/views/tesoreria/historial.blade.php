@extends('adminlte::page')

@section('title', 'Historial de Transacciones')

@section('content_header')
    <h1>{{ __('Historial de Transacciones') }}</h1>
@stop

@section('content')
    <input type="hidden" id="FormOpen" value="0">
    <div id="content-wrapper">
        @include('tesoreria.components.historialContent')
    </div>
@stop

@section('js')
    <script>
        window.routeHistorial = '{{ route("tesoreria.historial") }}';

        if (typeof Swal === 'undefined') {
            var s = document.createElement('script');
            s.src = 'https://cdn.jsdelivr.net/npm/sweetalert2@11';
            document.head.appendChild(s);
        }

        function injectContent(html) {
            const target = document.getElementById('content-wrapper');
            if (target) target.innerHTML = html;
        }

        function fetchAndSwap(url, onDone) {
            $.ajax({
                url: url,
                method: 'GET',
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            }).done(function(data) {
                injectContent(data);
                history.pushState({ urlPath: window.location.pathname }, document.title, url);
                $('#FormOpen').val(0);
                if (typeof onDone === 'function') onDone();
            }).fail(function() {
                Swal.fire('Error', 'No se pudo cargar el contenido.', 'error');
            });
        }

        // Filtrar por cliente
        $(document).on('change', '#filtro_cliente', function() {
            aplicarFiltros();
        });

        // Filtrar por fechas
        window.filtrarHistorial = function() {
            const ini = document.getElementById('hist_fecha_inicio').value;
            const fin = document.getElementById('hist_fecha_fin').value;
            if (!ini || !fin) {
                Swal.fire('Atención', 'Debe seleccionar ambas fechas.', 'warning');
                return;
            }
            if (ini > fin) {
                Swal.fire('Atención', 'La fecha de inicio no puede ser mayor que la fecha fin.', 'warning');
                return;
            }
            $('#filterHistorialModal').modal('hide');
            aplicarFiltros();
        };

        // Función centralizada para aplicar filtros
        function aplicarFiltros() {
            const clienteId = document.getElementById('filtro_cliente') ? document.getElementById('filtro_cliente').value : '';
            const buscar = document.querySelector('input[name="buscar"]') ? document.querySelector('input[name="buscar"]').value : '';
            const ini = document.getElementById('hist_fecha_inicio') ? document.getElementById('hist_fecha_inicio').value : '';
            const fin = document.getElementById('hist_fecha_fin') ? document.getElementById('hist_fecha_fin').value : '';

            let params = new URLSearchParams();
            if (clienteId) params.set('cliente_id', clienteId);
            if (buscar) params.set('buscar', buscar);
            if (ini) params.set('fecha_inicio', ini);
            if (fin) params.set('fecha_fin', fin);

            const url = `${window.routeHistorial}?${params.toString()}`;
            fetchAndSwap(url);
        }

        // Abre el reporte PDF filtrado
        window.generarPDFHistorial = function() {
            const clienteId = document.getElementById('filtro_cliente') ? document.getElementById('filtro_cliente').value : '';
            const buscar = document.querySelector('input[name="buscar"]') ? document.querySelector('input[name="buscar"]').value : '';
            const ini = document.getElementById('hist_fecha_inicio') ? document.getElementById('hist_fecha_inicio').value : '';
            const fin = document.getElementById('hist_fecha_fin') ? document.getElementById('hist_fecha_fin').value : '';

            let params = new URLSearchParams();
            if (clienteId) params.set('cliente_id', clienteId);
            if (buscar) params.set('buscar', buscar);
            if (ini) params.set('fecha_inicio', ini);
            if (fin) params.set('fecha_fin', fin);

            window.open(`/tesoreria/reporte-historial-pdf?${params.toString()}`, '_blank');
        };

        // Ver detalles de transacción
        function verDetalleTransaccion(transaccionId) {
            const $body = $('#detalleTransaccionBody');
            $body.html('<div class="text-center py-5"><i class="fas fa-spinner fa-spin fa-2x text-primary"></i><p class="mt-2">Cargando detalles...</p></div>');
            $('#detalleTransaccionModal').modal('show');

            $.ajax({
                url: `/tesoreria/transaccion/${transaccionId}`,
                method: 'GET',
                success: function(resp) {
                    if (resp.status === 'success') {
                        const d = resp.detalle;
                        const metodoPagoIcons = {
                            'efectivo': 'fas fa-money-bill-wave text-success',
                            'transferencia': 'fas fa-exchange-alt text-info',
                            'tarjeta': 'fas fa-credit-card text-warning',
                            'cheque': 'fas fa-money-check text-secondary',
                        };
                        const iconClass = metodoPagoIcons[d.metodo_pago.toLowerCase()] || 'fas fa-coins text-muted';

                        let cuentaDestino = '—';
                        if (d.tipo_movimiento === 'ingreso') {
                            const mp = d.metodo_pago.toLowerCase();
                            cuentaDestino = (mp === 'efectivo') ? '<span class="badge badge-success px-2 py-1"><i class="fas fa-cash-register mr-1"></i>Caja General</span>' :
                                '<span class="badge badge-info px-2 py-1"><i class="fas fa-university mr-1"></i>Cuenta Bancaria</span>';
                        }

                        let html = `
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <div class="card card-outline card-primary mb-0">
                                        <div class="card-header py-2"><h6 class="mb-0"><i class="fas fa-receipt mr-2"></i>Datos de la Transacción</h6></div>
                                        <div class="card-body py-2">
                                            <table class="table table-sm table-borderless mb-0">
                                                <tr><td class="text-muted" style="width:140px">Concepto:</td><td><b>${d.concepto}</b></td></tr>
                                                <tr><td class="text-muted">Fecha:</td><td>${d.fecha}</td></tr>
                                                <tr><td class="text-muted">Tipo:</td><td>${d.tipo_movimiento === 'ingreso' ? '<span class="badge badge-success"><i class="fas fa-arrow-up mr-1"></i>Ingreso</span>' : '<span class="badge badge-danger"><i class="fas fa-arrow-down mr-1"></i>Egreso</span>'}</td></tr>
                                                <tr><td class="text-muted">Monto:</td><td class="font-weight-bold ${d.tipo_movimiento === 'ingreso' ? 'text-success' : 'text-danger'}">${d.tipo_movimiento === 'ingreso' ? '+' : '-'}$${number_format(d.movimiento, 2)}</td></tr>
                                                <tr><td class="text-muted">Método Pago:</td><td><i class="${iconClass} mr-1"></i>${d.metodo_pago.charAt(0).toUpperCase() + d.metodo_pago.slice(1)}</td></tr>
                                                <tr><td class="text-muted">Cuenta Destino:</td><td>${cuentaDestino}</td></tr>
                                                ${d.descripcion ? `<tr><td class="text-muted">Descripción:</td><td>${d.descripcion}</td></tr>` : ''}
                                            </table>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="card card-outline card-info mb-0">
                                        <div class="card-header py-2"><h6 class="mb-0"><i class="fas fa-user mr-2"></i>Datos del Cliente</h6></div>
                                        <div class="card-body py-2">
                                            ${d.cliente_nombre ? `
                                            <table class="table table-sm table-borderless mb-0">
                                                <tr><td class="text-muted" style="width:100px">Nombre:</td><td><b>${d.cliente_nombre} ${d.cliente_apellido}</b></td></tr>
                                                <tr><td class="text-muted">Cédula:</td><td>${d.cliente_cedula || '—'}</td></tr>
                                                <tr><td class="text-muted">Teléfono:</td><td>${d.cliente_telefono || '—'}</td></tr>
                                                <tr><td class="text-muted">Email:</td><td>${d.cliente_email || '—'}</td></tr>
                                                <tr><td class="text-muted">Dirección:</td><td>${d.cliente_direccion || '—'}</td></tr>
                                            </table>
                                            ` : '<div class="text-center text-muted py-3"><i class="fas fa-user-slash fa-2x mb-2"></i><p class="mb-0">Movimiento manual — Sin cliente asociado</p></div>'}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        `;

                        // Factura info
                        if (d.numero_factura) {
                            html += `
                                <div class="card card-outline card-success mb-3">
                                    <div class="card-header py-2">
                                        <h6 class="mb-0"><i class="fas fa-file-invoice-dollar mr-2"></i>Factura #${d.numero_factura}</h6>
                                        <div class="card-tools">
                                            <span class="badge badge-${d.factura_estado === 'pagada' ? 'success' : (d.factura_estado === 'anulada' ? 'danger' : 'warning')} px-2 py-1">${d.factura_estado.toUpperCase()}</span>
                                            <span class="badge badge-secondary px-2 py-1 ml-1">${d.factura_tipo.toUpperCase()}</span>
                                        </div>
                                    </div>
                                    <div class="card-body py-2">
                            `;

                            // Productos
                            if (resp.productos && resp.productos.length > 0) {
                                html += `
                                    <div class="table-responsive">
                                        <table class="table table-striped table-sm table-hover mb-2">
                                            <thead class="bg-dark text-white">
                                                <tr>
                                                    <th>Código</th>
                                                    <th>Producto</th>
                                                    <th class="text-center">Cant.</th>
                                                    <th class="text-right">Precio Unit.</th>
                                                    <th class="text-right">Descuento</th>
                                                    <th class="text-right">Subtotal</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                `;
                                resp.productos.forEach(item => {
                                    html += `
                                        <tr>
                                            <td><code>${item.codigo_barra}</code></td>
                                            <td>${item.producto_nombre}</td>
                                            <td class="text-center">${item.cantidad}</td>
                                            <td class="text-right">$${number_format(item.precio_unitario, 2)}</td>
                                            <td class="text-right">$${number_format(item.descuento, 2)}</td>
                                            <td class="text-right">$${number_format(item.subtotal, 2)}</td>
                                        </tr>
                                    `;
                                });
                                html += `
                                            </tbody>
                                        </table>
                                    </div>
                                    <div class="row">
                                        <div class="col-lg-4 col-sm-5 ml-auto">
                                            <table class="table table-clear table-sm">
                                                <tbody>
                                                    <tr><td><strong>Subtotal</strong></td><td class="text-right">$${number_format(d.factura_subtotal, 2)}</td></tr>
                                                    <tr><td><strong>Descuento</strong></td><td class="text-right">$${number_format(d.factura_descuento, 2)}</td></tr>
                                                    <tr><td><strong>Impuesto (IVA 16%)</strong></td><td class="text-right">$${number_format(d.factura_impuesto, 2)}</td></tr>
                                                    <tr class="bg-light"><td><strong>Total General</strong></td><td class="text-right"><h5 class="mb-0 text-success"><b>$${number_format(d.factura_total, 2)}</b></h5></td></tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                `;
                            } else {
                                html += '<div class="text-center text-muted py-2"><i class="fas fa-box-open fa-2x mb-2"></i><p class="mb-0">No hay productos asociados a esta factura.</p></div>';
                            }

                            html += '</div></div>';
                        }

                        // Saldos
                        html += `
                            <div class="row mt-2">
                                <div class="col-md-4">
                                    <div class="info-box bg-light shadow-sm">
                                        <span class="info-box-icon bg-secondary"><i class="fas fa-history"></i></span>
                                        <div class="info-box-content">
                                            <span class="info-box-text">Saldo Anterior</span>
                                            <span class="info-box-number">$${number_format(d.saldo_anterior, 2)}</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="info-box bg-light shadow-sm">
                                        <span class="info-box-icon bg-${d.tipo_movimiento === 'ingreso' ? 'success' : 'danger'}"><i class="fas fa-${d.tipo_movimiento === 'ingreso' ? 'plus' : 'minus'}"></i></span>
                                        <div class="info-box-content">
                                            <span class="info-box-text">Movimiento</span>
                                            <span class="info-box-number text-${d.tipo_movimiento === 'ingreso' ? 'success' : 'danger'}">${d.tipo_movimiento === 'ingreso' ? '+' : '-'}$${number_format(d.movimiento, 2)}</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="info-box bg-light shadow-sm">
                                        <span class="info-box-icon bg-primary"><i class="fas fa-wallet"></i></span>
                                        <div class="info-box-content">
                                            <span class="info-box-text">Saldo Final</span>
                                            <span class="info-box-number">$${number_format(d.saldo_final, 2)}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        `;

                        $body.html(html);
                    } else {
                        $body.html('<div class="alert alert-danger">Error al cargar datos.</div>');
                    }
                },
                error: function(xhr) {
                    $body.html('<div class="alert alert-danger">Error de servidor al cargar datos.</div>');
                }
            });
        }

        // Formateador numérico
        function number_format(number, decimals) {
            return parseFloat(number).toFixed(decimals).replace(/\d(?=(\d{3})+\.)/g, '$&,');
        }
    </script>
@endsection
