@extends('adminlte::page')

@section('title', 'Facturación')

@section('content_header')
    <h1>{{ __('Facturación') }}</h1>
@stop

@section('content')
    <input type="hidden" id="FormOpen" value="0">
    <div id="content-wrapper">
        @if (session('success'))
            <div class="alert alert-success alert-dismissible">
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                <h5><i class="icon fas fa-check"></i> ¡Éxito!</h5>
                {{ session('success') }}
            </div>
        @endif
        @include('facturas.components.indexContent')
    </div>
@stop

@section('js')
    <script>
        window.routeFacturasIndex = '{{ route("facturas.index") }}';

        window.generarPDFFacturas = function(e) {
            e.preventDefault();
            const ini = document.getElementById('rep_fecha_inicio').value;
            const fin = document.getElementById('rep_fecha_fin').value;
            window.open(`/facturas/reporte-pdf?fecha_inicio=${ini}&fecha_fin=${fin}`, '_blank');
        };

        window.generarExcelFacturas = function(e) {
            e.preventDefault();
            const ini = document.getElementById('rep_fecha_inicio').value;
            const fin = document.getElementById('rep_fecha_fin').value;
            window.location.href = `/facturas/reporte-excel?fecha_inicio=${ini}&fecha_fin=${fin}`;
        };

        window.filtrarTablaFacturas = function() {
            const ini = document.getElementById('rep_fecha_inicio').value;
            const fin = document.getElementById('rep_fecha_fin').value;
            if (!ini || !fin) {
                Swal.fire('Atención', 'Debe seleccionar ambas fechas.', 'warning');
                return;
            }
            if (ini > fin) {
                Swal.fire('Atención', 'La fecha de inicio no puede ser mayor que la fecha fin.', 'warning');
                return;
            }
            $('#filterModal').modal('hide');
            fetchAndSwap(`${window.routeFacturasIndex}?fecha_inicio=${ini}&fecha_fin=${fin}`);
        };

        function reloadTable() {
            const table = document.querySelector('#example1')
            if (!table) return

            fetch(window.location.href, {
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                })
                .then(res => res.text())
                .then(html => {
                    const parser = new DOMParser()
                    const doc = parser.parseFromString(html, 'text/html')
                    const newTbody = doc.querySelector('#example1 tbody')
                    const oldTbody = table.querySelector('tbody')
                    if (newTbody && oldTbody) {
                        oldTbody.innerHTML = newTbody.innerHTML
                    }
                })
                .catch(err => console.error('Error al recargar la tabla:', err))
        }

        if (typeof Swal === 'undefined') {
            var s = document.createElement('script');
            s.src = 'https://cdn.jsdelivr.net/npm/sweetalert2@11';
            document.head.appendChild(s);
        }

        function injectContent(html) {
            const target = document.getElementById('content-wrapper');
            if (!target) return;
            target.innerHTML = html;

            // Evaluate any <script> tags in the injected HTML
            const scripts = target.querySelectorAll('script');
            scripts.forEach(function(oldScript) {
                const newScript = document.createElement('script');
                if (oldScript.src) {
                    newScript.src = oldScript.src;
                } else {
                    newScript.textContent = oldScript.textContent;
                }
                oldScript.parentNode.removeChild(oldScript);
                document.body.appendChild(newScript);
            });
        }

        function fetchAndSwap(url, onDone) {
            $.ajax({
                url: url,
                method: 'GET',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            }).done(function(data) {
                injectContent(data);
                history.pushState({
                    urlPath: window.location.pathname
                }, document.title, url);
                
                if (/\/facturas\/create(\b|\/|\?|$)/.test(url)) {
                    $('#FormOpen').val(1);
                } else {
                    $('#FormOpen').val(0);
                }
                if (typeof onDone === 'function') onDone();
            }).fail(function() {
                Swal.fire('Error', 'No se pudo cargar el contenido.', 'error');
            });
        }

        function GoTo(url) {
            var formOpenVal = $('#FormOpen').val();
            if (formOpenVal == 1) {
                Swal.fire({
                    title: '¿Quiere salir de esta pantalla?',
                    text: 'Esta acción causará que se pierdan los datos del formulario!',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Sí, salir!',
                    cancelButtonText: 'No, cancelar!'
                }).then((result) => {
                    if (result.isConfirmed) {
                        fetchAndSwap(url);
                        $('#FormOpen').val(0);
                    }
                });
            } else {
                fetchAndSwap(url);
            }
        }

        window.addEventListener('popstate', function(event) {
            if (event.state && event.state.urlPath) {
                $.ajax({
                    url: location.pathname + location.search,
                    method: 'GET',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                }).done(function(data) {
                    injectContent(data);
                });
            }
        });

        // Ver Detalles de Factura dinámicamente
        function verDetallesFactura(facturaId) {
            const $body = $('#detalleModalBody');
            $body.html('<div class="text-center py-5"><i class="fas fa-spinner fa-spin fa-2x text-primary"></i><p class="mt-2">Cargando detalles de factura...</p></div>');
            
            // Set dynamic PDF print link href
            $('#btnImprimirFacturaPDF').attr('href', `/facturas/${facturaId}/reporte-pdf`);
            
            $('#detalleModal').modal('show');

            $.ajax({
                url: `/facturas/${facturaId}`,
                method: 'GET',
                success: function(resp) {
                    if (resp.status === 'success') {
                        const fact = resp.factura;
                        
                        // Encabezado
                        let html = `
                            <div class="row mb-4">
                                <div class="col-sm-6">
                                    <h5 class="mb-2"><b>Datos de la Empresa</b></h5>
                                    <div><strong>Librería UPTP</strong></div>
                                    <div>UPTP "J.J. Montilla"</div>
                                    <div>Calle Principal, Guanare, Portuguesa</div>
                                </div>
                                <div class="col-sm-6 text-sm-right">
                                    <h5 class="mb-2 text-primary"><b>Factura #${fact.numero_factura}</b></h5>
                                    <div><b>Fecha Emisión:</b> ${fact.fecha}</div>
                                    <div><b>Condición:</b> ${fact.tipo.toUpperCase()}</div>
                                    <div><b>Estado:</b> <span class="badge badge-${fact.estado === 'pagada' ? 'success' : (fact.estado === 'anulada' ? 'danger' : 'warning')}">${fact.estado.toUpperCase()}</span></div>
                                </div>
                            </div>
                            <hr>
                            <div class="row mb-4">
                                <div class="col-sm-12">
                                    <h6 class="mb-2 font-weight-bold">Datos del Cliente:</h6>
                                    <div><b>Nombre:</b> ${fact.cliente_nombre} ${fact.cliente_apellido || ''}</div>
                                    <div><b>Cédula:</b> ${fact.cedula || '—'}</div>
                                    <div><b>Teléfono:</b> ${fact.telefono || '—'}</div>
                                    <div><b>Email:</b> ${fact.email || '—'}</div>
                                    <div><b>Dirección:</b> ${fact.direccion || '—'}</div>
                                </div>
                            </div>
                            <div class="table-responsive-sm">
                                <table class="table table-striped table-sm">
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

                        resp.detalles.forEach(item => {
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
                                            <tr>
                                                <td class="left"><strong>Subtotal</strong></td>
                                                <td class="right text-right">$${number_format(fact.subtotal, 2)}</td>
                                            </tr>
                                            <tr>
                                                <td class="left"><strong>Descuento</strong></td>
                                                <td class="right text-right">$${number_format(fact.descuento, 2)}</td>
                                            </tr>
                                            <tr>
                                                <td class="left"><strong>Impuesto (IVA 16%)</strong></td>
                                                <td class="right text-right">$${number_format(fact.impuesto, 2)}</td>
                                            </tr>
                                            <tr class="bg-light">
                                                <td class="left"><strong>Total General</strong></td>
                                                <td class="right text-right"><h5 class="mb-0 text-success"><b>$${number_format(fact.total, 2)}</b></h5></td>
                                            </tr>
                                        </tbody>
                                    </table>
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

        // Anular Factura
        function anularFactura(facturaId, numeroFactura) {
            Swal.fire({
                title: '¿Confirmar Anulación?',
                text: `¿Estás seguro de que deseas anular la factura #${numeroFactura}? Esto reintegrará el stock al inventario y reversará cualquier movimiento financiero relacionado en tesorería.`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Sí, anular factura!',
                cancelButtonText: 'No, cancelar'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: `/facturas/${facturaId}`,
                        method: 'DELETE',
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                            'X-Requested-With': 'XMLHttpRequest'
                        },
                        success: function(resp) {
                            if (resp.status === 'success') {
                                Swal.fire('Factura Anulada', resp.message, 'success');
                                fetchAndSwap(window.routeFacturasIndex);
                            } else {
                                Swal.fire('Error', resp.message, 'error');
                            }
                        },
                        error: function(xhr) {
                            let msg = 'Error interno del servidor.';
                            if (xhr.responseJSON?.message) msg = xhr.responseJSON.message;
                            Swal.fire('Error', msg, 'error');
                        }
                    });
                }
            });
        }

        // Formateador numérico
        function number_format(number, decimals) {
            return parseFloat(number).toFixed(decimals).replace(/\d(?=(\d{3})+\.)/g, '$&,');
        }
    </script>
@endsection
