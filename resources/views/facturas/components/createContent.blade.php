<style>
/* Estilos para asegurar que las flechitas (spinners) de los inputs numéricos sean visibles y clickeables */
.cantidad-input, .precio-input, .descuento-input {
    text-align: left !important;
    padding-right: 25px !important;
}
</style>
<div class="row">
    <div class="col-md-12">
        <div class="card card-primary shadow-lg">
            <div class="card-header bg-primary">
                <h3 class="card-title"><i class="fas fa-file-invoice-dollar mr-2"></i><b>Registro de Factura de Venta</b></h3>
                <div class="card-tools">
                    <a href="javascript:void(0)" class="btn btn-tool text-white" onclick="GoTo('{{ route('facturas.index') }}')">
                        <i class="fas fa-arrow-left mr-1"></i>
                        <b>Volver</b>
                    </a>
                </div>
            </div>

            <form id="facturaForm" action="{{ isset($factura) ? route('facturas.update', $factura->id) : route('facturas.store') }}" method="POST">
                @csrf
                @if(isset($factura))
                    <input type="hidden" name="factura_id" id="factura_id" value="{{ $factura->id }}">
                @endif
                <div class="card-body">
                    <h5 class="text-primary mb-3"><i class="fas fa-info-circle mr-2"></i>Cabecera de Factura</h5>
                    <div class="row">
                        <div class="col-md-4 form-group">
                            <label for="cliente_id">Cliente <span class="text-danger">*</span></label>
                            <select name="cliente_id" id="cliente_id" class="form-control select2" required style="width: 100%;" data-url="{{ route('facturas.buscarClientes') }}">
                                <option value="" {{ old('cliente_id', $factura->cliente_id ?? '') ? '' : 'selected' }}>Seleccione Cliente...</option>
                                @foreach ($clientes as $cli)
                                    <option value="{{ $cli->id }}" {{ (string) old('cliente_id', $factura->cliente_id ?? '') === (string) $cli->id ? 'selected' : '' }}>{{ $cli->nombre }} {{ $cli->apellido }} (Céd: {{ $cli->cedula }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4 form-group">
                            <label for="tipo">Condición de Pago <span class="text-danger">*</span></label>
                            <select name="tipo" id="tipo" class="form-control" required>
                                <option value="contado" {{ old('tipo', $factura->tipo ?? 'contado') === 'contado' ? 'selected' : '' }}>Contado (Pago Inmediato)</option>
                                <option value="credito" {{ old('tipo', $factura->tipo ?? '') === 'credito' ? 'selected' : '' }}>Crédito</option>
                            </select>
                        </div>
                        <div class="col-md-4 form-group">
                            <label for="metodo_pago">Método de Pago</label>
                            <select name="metodo_pago" id="metodo_pago" class="form-control">
                                <option value="efectivo" {{ old('metodo_pago', $factura->metodo_pago ?? 'efectivo') === 'efectivo' ? 'selected' : '' }}>Efectivo</option>
                                <option value="tarjeta" {{ old('metodo_pago', $factura->metodo_pago ?? '') === 'tarjeta' ? 'selected' : '' }}>Tarjeta</option>
                                <option value="transferencia" {{ old('metodo_pago', $factura->metodo_pago ?? '') === 'transferencia' ? 'selected' : '' }}>Transferencia</option>
                                <option value="pago_movil" {{ old('metodo_pago', $factura->metodo_pago ?? '') === 'pago_movil' ? 'selected' : '' }}>Pago Móvil</option>
                                <option value="biopago" {{ old('metodo_pago', $factura->metodo_pago ?? '') === 'biopago' ? 'selected' : '' }}>Biopago</option>
                                <option value="binance" {{ old('metodo_pago', $factura->metodo_pago ?? '') === 'binance' ? 'selected' : '' }}>Binance</option>
                                <option value="zelle" {{ old('metodo_pago', $factura->metodo_pago ?? '') === 'zelle' ? 'selected' : '' }}>Zelle</option>
                            </select>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4 form-group">
                            <label for="fecha">Fecha Emisión <span class="text-danger">*</span></label>
                            <input type="date" name="fecha" id="fecha" class="form-control" value="{{ old('fecha', $factura->fecha ?? date('Y-m-d')) }}" required>
                        </div>
                        <div class="col-md-4 form-group">
                            <label for="estado">Estado Inicial <span class="text-danger">*</span></label>
                            <select name="estado" id="estado" class="form-control" required>
                                <option value="pagada" {{ old('estado', $factura->estado ?? 'pagada') === 'pagada' ? 'selected' : '' }}>Pagada</option>
                                <option value="pendiente" {{ old('estado', $factura->estado ?? '') === 'pendiente' ? 'selected' : '' }}>Pendiente</option>
                            </select>
                        </div>
                        <div class="col-md-4 form-group">
                            <label for="numero_factura">Nº Factura (Opcional)</label>
                            <input type="text" name="numero_factura" id="numero_factura" class="form-control" placeholder="Autogenerado si se deja vacío" value="{{ old('numero_factura', $factura->numero_factura ?? '') }}">
                        </div>
                    </div>

                    <hr>
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="text-primary mb-0"><i class="fas fa-shopping-basket mr-2"></i>Detalle de Productos</h5>
                        <button type="button" id="btnAgregarFila" class="btn btn-success btn-sm shadow-sm">
                            <i class="fas fa-plus mr-1"></i> Agregar Producto
                        </button>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-bordered table-striped table-sm" id="tablaDetalles">
                            <thead class="bg-secondary text-white">
                                <tr>
                                    <th>Producto</th>
                                    <th style="width: 130px; text-align: center;">Stock Disponible</th>
                                    <th style="width: 120px; text-align: center;">Cantidad</th>
                                    <th style="width: 140px; text-align: right;">Precio Unitario</th>
                                    <th style="width: 120px; text-align: right;">Descuento ($)</th>
                                    <th style="width: 150px; text-align: right;">Subtotal</th>
                                    <th style="width: 60px; text-align: center;">Quitar</th>
                                </tr>
                            </thead>
                            <tbody id="detallesBody">
                                <!-- Filas añadidas dinámicamente -->
                            </tbody>
                        </table>
                    </div>

                    <hr>
                    <div class="row">
                        <div class="col-md-6">
                            <!-- Espacio para observaciones -->
                        </div>
                        <div class="col-md-6">
                            <div class="card bg-light shadow-sm">
                                <div class="card-body py-2 px-3">
                                    <div class="d-flex justify-content-between mb-1">
                                        <span>Subtotal:</span>
                                        <span class="font-weight-bold" id="lblSubtotal">$0.00</span>
                                    </div>
                                    <div class="d-flex justify-content-between mb-1">
                                        <span>Descuentos:</span>
                                        <span class="font-weight-bold text-danger" id="lblDescuento">-$0.00</span>
                                    </div>
                                    <div class="d-flex justify-content-between mb-1">
                                        <span>IVA (16%):</span>
                                        <span class="font-weight-bold" id="lblImpuesto">$0.00</span>
                                    </div>
                                    <hr class="my-1">
                                    <div class="d-flex justify-content-between text-success">
                                        <span class="h5 mb-0"><b>Total General:</b></span>
                                        <span class="h5 mb-0"><b id="lblTotal">$0.00</b></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Campos ocultos para enviar al servidor -->
                    <input type="hidden" name="subtotal" id="inputSubtotal" value="0">
                    <input type="hidden" name="descuento" id="inputDescuento" value="0">
                    <input type="hidden" name="impuesto" id="inputImpuesto" value="0">
                    <input type="hidden" name="total" id="inputTotal" value="0">

                    <div class="form-group text-right mt-3 mb-0">
                        <a href="javascript:void(0)" onclick="GoTo('{{ route('facturas.index') }}')" class="btn btn-danger mr-2">Cancelar</a>
                        <button type="submit" class="btn btn-success shadow"><i class="fas fa-save mr-1"></i> Guardar y Procesar Factura</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
(function() {
    // Fallback para GoTo si se carga directamente
    if (typeof window.GoTo !== 'function') {
        window.GoTo = function(url) {
            window.location.href = url;
        };
    }

    // Marcar que el formulario está abierto al cargar
    if ($('#FormOpen').length) {
        $('#FormOpen').val(1);
    }

    // Declaración del array de productos para lectura en JS
    const listaProductos = @json($productos);
    const detallesFactura = @json($detalles ?? []);

    // Inicializar filas con los detalles existentes o con una fila nueva
    if (detallesFactura.length > 0) {
        $('#detallesBody').empty();
        detallesFactura.forEach(function(detalle) {
            agregarFila(detalle);
        });
        calcularTotales();
    } else {
        agregarFila();
    }

    function initClienteSelect2() {
        $('#cliente_id').select2({
            placeholder: 'Seleccione Cliente...',
            allowClear: true,
            theme: 'bootstrap4',
            ajax: {
                url: $('#cliente_id').data('url'),
                dataType: 'json',
                delay: 250,
                data: function(params) {
                    return {
                        term: params.term || '',
                        page: params.page || 1
                    };
                },
                processResults: function(data, params) {
                    params.page = params.page || 1;
                    return {
                        results: data.results,
                        pagination: {
                            more: data.pagination.more
                        }
                    };
                },
                cache: true
            },
            minimumInputLength: 0,
            templateResult: function(item) {
                if (item.loading) return item.text;
                return `<div>${item.text}</div>`;
            },
            templateSelection: function(item) {
                return item.text || item.id || 'Seleccione Cliente...';
            }
        });

        $('#cliente_id').on('select2:open', function() {
            var $select = $(this);
            var url = $select.data('url');
            $.ajax({
                url: url,
                dataType: 'json',
                data: { term: '', page: 1 }
            }).done(function(data) {
                if (!data || !data.results) return;
                data.results.forEach(function(item) {
                    if ($select.find('option[value="' + item.id + '"]').length === 0) {
                        var newOption = new Option(item.text, item.id, false, false);
                        $select.append(newOption);
                    }
                });
                setTimeout(function() {
                    var $search = $('.select2-container--open .select2-search__field');
                    if ($search.length) {
                        $search.prop('disabled', false).focus();
                    }
                }, 10);
            });
        });
    }

    // Load Select2 assets dynamically if not already loaded, then init
    if (typeof $.fn.select2 === 'undefined') {
        var css1 = document.createElement('link');
        css1.rel = 'stylesheet';
        css1.href = 'https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css';
        document.head.appendChild(css1);

        var css2 = document.createElement('link');
        css2.rel = 'stylesheet';
        css2.href = '{{ asset("vendor/almasaeed2010/adminlte/plugins/select2-bootstrap4-theme/select2-bootstrap4.min.css") }}';
        document.head.appendChild(css2);

        var script = document.createElement('script');
        script.src = 'https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js';
        script.onload = function() {
            initClienteSelect2();
        };
        document.body.appendChild(script);
    } else {
        initClienteSelect2();
    }

    // Sincronizar estado inicial según condición de pago
    $('#tipo').on('change', function() {
        if ($(this).val() === 'credito') {
            $('#estado').val('pendiente');
            $('#metodo_pago').val('efectivo').prop('disabled', true);
        } else {
            $('#estado').val('pagada');
            $('#metodo_pago').prop('disabled', false);
        }
    });

    // Botón Agregar Fila
    $('#btnAgregarFila').on('click', function() {
        agregarFila();
    });

    // Eliminar fila
    $(document).on('click', '.btn-remove-row', function() {
        $(this).closest('tr').remove();
        calcularTotales();
    });

    // Al cambiar el producto seleccionado
    $(document).on('change', '.select-producto', function() {
        const tr = $(this).closest('tr');
        const prodId = $(this).val();
        const prod = listaProductos.find(p => p.id_producto == prodId);

        if (prod) {
            const stockActual = typeof prod.stock_actual !== 'undefined' ? prod.stock_actual : 0;
            tr.find('.stock-lbl').text(stockActual);
            tr.find('.cantidad-input').attr('max', stockActual).val(stockActual > 0 ? 1 : 0);
            tr.find('.precio-input').val(prod.precio);
            tr.find('.descuento-input').val(0);
            tr.find('.subtotal-input').val(prod.precio);
        } else {
            tr.find('.stock-lbl').text('0');
            tr.find('.cantidad-input').val(0);
            tr.find('.precio-input').val(0);
            tr.find('.descuento-input').val(0);
            tr.find('.subtotal-input').val(0);
        }
        calcularTotales();
    });

    // Al alterar cantidad, precio o descuento (input + change para capturar spinners/flechitas)
    $(document).on('input change', '.cantidad-input, .precio-input, .descuento-input', function() {
        const tr = $(this).closest('tr');
        const cant = parseInt(tr.find('.cantidad-input').val()) || 0;
        const precio = parseFloat(tr.find('.precio-input').val()) || 0;
        const desc = parseFloat(tr.find('.descuento-input').val()) || 0;

        const sub = (cant * precio) - desc;
        tr.find('.subtotal-input').val(sub >= 0 ? sub.toFixed(2) : 0.00);

        calcularTotales();
    });

    // Interceptar envío del formulario
    $('#facturaForm').on('submit', function(e) {
        e.preventDefault();

        // Validar que haya al menos una fila
        if ($('#detallesBody tr').length === 0) {
            Swal.fire('Error', 'Debe agregar al menos un producto a la factura.', 'error');
            return;
        }

        // Compilar el objeto de envío
        const formObj = {
            cliente_id: $('#cliente_id').val(),
            tipo: $('#tipo').val(),
            metodo_pago: $('#metodo_pago').val(),
            fecha: $('#fecha').val(),
            estado: $('#estado').val(),
            numero_factura: $('#numero_factura').val(),
            subtotal: parseFloat($('#inputSubtotal').val()),
            descuento: parseFloat($('#inputDescuento').val()),
            impuesto: parseFloat($('#inputImpuesto').val()),
            total: parseFloat($('#inputTotal').val()),
            detalles: []
        };

        let stockInsuficiente = false;
        let errorMsg = '';

        $('#detallesBody tr').each(function(index, el) {
            const tr = $(el);
            const prodId = tr.find('.select-producto').val();
            const cant = parseInt(tr.find('.cantidad-input').val()) || 0;
            const stock = parseInt(tr.find('.stock-lbl').text()) || 0;
            const precio = parseFloat(tr.find('.precio-input').val()) || 0;
            const desc = parseFloat(tr.find('.descuento-input').val()) || 0;
            const sub = parseFloat(tr.find('.subtotal-input').val()) || 0;

            if (!prodId) {
                stockInsuficiente = true;
                errorMsg = 'Por favor seleccione un producto para todas las filas.';
                return false;
            }

            if (cant <= 0) {
                stockInsuficiente = true;
                errorMsg = 'La cantidad debe ser mayor que 0.';
                return false;
            }

            if (cant > stock) {
                stockInsuficiente = true;
                const prodNom = tr.find('.select-producto option:selected').text();
                errorMsg = `Stock insuficiente para ${prodNom}. Disponible: ${stock}`;
                return false;
            }

            formObj.detalles.push({
                producto_id: parseInt(prodId),
                cantidad: cant,
                precio_unitario: precio,
                descuento: desc,
                subtotal: sub
            });
        });

        if (stockInsuficiente) {
            Swal.fire('Error de Validación', errorMsg, 'error');
            return;
        }

        // Envío AJAX
        $.ajax({
            url: $(this).attr('action'),
            method: 'POST',
            data: JSON.stringify(formObj),
            contentType: 'application/json',
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            },
            success: function(resp) {
                if (resp && resp.status === 'success') {
                    if (resp.pdf_url) {
                        window.open(resp.pdf_url, '_blank');
                    }
                    $('#FormOpen').val(0);
                    GoTo('{{ route('facturas.index') }}');
                    setTimeout(function() {
                        Swal.fire('Factura Guardada', resp.message, 'success');
                    }, 600);
                } else {
                    Swal.fire('Error', resp.message || 'Error desconocido.', 'error');
                }
            },
            error: function(xhr) {
                let msg = 'Error al registrar la factura.';
                if (xhr.responseJSON && xhr.responseJSON.message) msg = xhr.responseJSON.message;
                Swal.fire('Error', msg, 'error');
            }
        });
    });

    // Añadir una nueva fila
    function agregarFila(detalle = null) {
        let options = '<option value="" disabled selected>Seleccione producto...</option>';
        listaProductos.forEach(p => {
            const selected = detalle && detalle.producto_id == p.id_producto ? 'selected' : '';
            options += `<option value="${p.id_producto}" ${selected}>${p.nombre} (Cód: ${p.codigo_barra})</option>`;
        });

        const cantidad = detalle ? detalle.cantidad : 0;
        const precio = detalle ? parseFloat(detalle.precio_unitario).toFixed(2) : '0.00';
        const descuento = detalle ? parseFloat(detalle.descuento).toFixed(2) : '0.00';
        const subtotal = detalle ? parseFloat(detalle.subtotal).toFixed(2) : '0.00';
        const stockVal = detalle ? (listaProductos.find(p => p.id_producto == detalle.producto_id)?.stock_actual || 0) : 0;

        const html = `
            <tr>
                <td>
                    <select class="form-control form-control-sm select-producto" required>
                        ${options}
                    </select>
                </td>
                <td class="text-center font-weight-bold" style="padding-top: 10px;">
                    <span class="stock-lbl">${stockVal}</span>
                </td>
                <td>
                    <input type="number" class="form-control form-control-sm cantidad-input text-center" min="1" value="${cantidad}" required>
                </td>
                <td>
                    <input type="number" step="0.01" class="form-control form-control-sm precio-input text-right" min="0" value="${precio}" required>
                </td>
                <td>
                    <input type="number" step="0.01" class="form-control form-control-sm descuento-input text-right" min="0" value="${descuento}">
                </td>
                <td>
                    <input type="number" step="0.01" class="form-control form-control-sm subtotal-input text-right" value="${subtotal}" readonly>
                </td>
                <td class="text-center">
                    <button type="button" class="btn btn-danger btn-xs btn-remove-row"><i class="fas fa-trash"></i></button>
                </td>
            </tr>
        `;
        $('#detallesBody').append(html);
    }

    // Calcular totales de la factura
    function calcularTotales() {
        let subtotal = 0;
        let descuento = 0;

        $('#detallesBody tr').each(function(index, el) {
            const tr = $(el);
            const cant = parseInt(tr.find('.cantidad-input').val()) || 0;
            const precio = parseFloat(tr.find('.precio-input').val()) || 0;
            const desc = parseFloat(tr.find('.descuento-input').val()) || 0;

            subtotal += (cant * precio);
            descuento += desc;
        });

        // Impuesto del 16% sobre subtotal neto
        const neto = subtotal - descuento;
        const impuesto = (neto > 0) ? (neto * 0.16) : 0.00;
        const total = (neto > 0) ? (neto + impuesto) : 0.00;

        // Renderizar etiquetas
        $('#lblSubtotal').text('$' + subtotal.toFixed(2));
        $('#lblDescuento').text('-$' + descuento.toFixed(2));
        $('#lblImpuesto').text('$' + impuesto.toFixed(2));
        $('#lblTotal').text('$' + total.toFixed(2));

        // Cargar en inputs ocultos
        $('#inputSubtotal').val(subtotal.toFixed(2));
        $('#inputDescuento').val(descuento.toFixed(2));
        $('#inputImpuesto').val(impuesto.toFixed(2));
        $('#inputTotal').val(total.toFixed(2));
    }
})();
</script>

