<style>
/* Ocultar las flechas (spinners) de los inputs numéricos para una apariencia limpia */
input::-webkit-outer-spin-button,
input::-webkit-inner-spin-button {
    -webkit-appearance: none;
    margin: 0;
}
input[type=number] {
    -moz-appearance: textfield;
}

/* Alineaciones correctas para los campos de la tabla */
.cantidad-input {
    text-align: center !important;
    font-weight: bold;
}
.precio-input, .descuento-input, .subtotal-input {
    text-align: right !important;
}

/* Forzar que el contenedor de la tabla tenga espacio suficiente abajo para que el desplegable abra hacia abajo */
.table-responsive {
    min-height: 280px !important;
    overflow: visible !important;
}

/* Adaptación del alto y padding de Select2 al tamaño form-control-sm */
.select2-container--bootstrap4 .select2-selection--single {
    height: calc(1.8125rem + 2px) !important;
    padding: .25rem .5rem !important;
    font-size: .875rem !important;
    line-height: 1.5 !important;
    border-radius: .2rem !important;
}
.select2-container--bootstrap4 .select2-selection--single .select2-selection__rendered {
    line-height: 1.5 !important;
    padding-left: 0 !important;
    padding-right: 20px !important;
}
.select2-container--bootstrap4 .select2-selection--single .select2-selection__arrow {
    height: calc(1.8125rem) !important;
}

/* Adaptar Select2 al modo oscuro */
.select2-container--bootstrap4 .select2-selection--single {
    background-color: #343a40 !important;
    border: 1px solid #4b545c !important;
    color: #fff !important;
}
.select2-container--bootstrap4 .select2-selection--single .select2-selection__rendered {
    color: #fff !important;
}
.select2-container--bootstrap4 .select2-selection--single .select2-selection__placeholder {
    color: #c2c7d0 !important;
}
.select2-container--bootstrap4 .select2-selection--single .select2-selection__arrow b {
    border-color: #fff transparent transparent transparent !important;
}
.select2-container--bootstrap4.select2-container--open .select2-selection--single .select2-selection__arrow b {
    border-color: transparent transparent #fff transparent !important;
}

/* Menú desplegable (Dropdown) de Select2 en Modo Oscuro */
.select2-dropdown {
    background-color: #343a40 !important;
    border: 1px solid #4b545c !important;
    color: #fff !important;
    box-shadow: 0 4px 8px rgba(0,0,0,0.5) !important;
}
.select2-container--bootstrap4 .select2-search--dropdown .select2-search__field {
    background-color: #2b3035 !important;
    border: 1px solid #4b545c !important;
    color: #fff !important;
}
.select2-results__option {
    color: #fff !important;
    padding: 6px 12px !important;
}
.select2-results__option[aria-disabled=true] {
    color: #6c757d !important;
    background-color: transparent !important;
}
.select2-results__option--highlighted[aria-selected] {
    background-color: #007bff !important;
    color: #fff !important;
}
.select2-results__option[aria-selected=true] {
    background-color: #4b545c !important;
    color: #fff !important;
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
                                    <option value="{{ $cli->id }}" {{ (string) old('cliente_id', $factura->cliente_id ?? '') === (string) $cli->id ? 'selected' : '' }}>{{ $cli->nombre ?? $cli->name }} {{ $cli->apellido }} (Céd: {{ $cli->cedula }})</option>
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
                        <div class="col-md-4 form-group">
                            <label for="banco">Banco Asociado</label>
                            <select name="banco" id="banco" class="form-control">
                                <option value="">Ninguno (Efectivo/Otro)</option>
                                <option value="Banesco" {{ old('banco', $factura->banco ?? '') === 'Banesco' ? 'selected' : '' }}>Banco Banesco</option>
                                <option value="Banco de Venezuela" {{ old('banco', $factura->banco ?? '') === 'Banco de Venezuela' ? 'selected' : '' }}>Banco de Venezuela</option>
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

    function init() {
        // Declaración del array de productos para lectura en JS
        const listaProductos = @json($productos ?? []);
        const detallesFactura = @json($detalles ?? []);

        // Marcar que el formulario está abierto al cargar
        if ($('#FormOpen').length) {
            $('#FormOpen').val(1);
        }

        function initSelect2IfAvailable($element, options) {
            if (typeof $.fn.select2 === 'function') {
                $element.select2($.extend({
                    allowClear: false,
                    theme: 'bootstrap4',
                    width: '100%'
                }, options || {}));
            }
        }

        function initProductoSelect2($element) {
            initSelect2IfAvailable($element, {
                placeholder: 'Seleccione producto...',
                ajax: {
                    url: '{{ route("facturas.buscarProductos") }}',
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
                minimumInputLength: 0
            });
        }

        window.agregarFilaFactura = function(detalle = null) {
            const tbody = document.getElementById('detallesBody');
            if (!tbody) return;

            let options = '<option value="" disabled selected>Seleccione producto...</option>';
            if (detalle) {
                const p = Array.isArray(listaProductos) ? listaProductos.find(prod => prod.id_producto == detalle.producto_id) : null;
                if (p) {
                    const stockLabel = Number(p.stock_actual || 0) <= 0 ? ' (Agotado)' : ` (Stock: ${p.stock_actual})`;
                    options = `<option value="${p.id_producto}" selected>${p.nombre} (Cód: ${p.codigo_barra})${stockLabel}</option>`;
                } else {
                    options = `<option value="${detalle.producto_id}" selected>Producto #${detalle.producto_id}</option>`;
                }
            }

            const cantidad = detalle ? detalle.cantidad : 1;
            const precio = detalle ? parseFloat(detalle.precio_unitario).toFixed(2) : '0.00';
            const descuento = detalle ? parseFloat(detalle.descuento).toFixed(2) : '0.00';
            const subtotal = detalle ? parseFloat(detalle.subtotal).toFixed(2) : '0.00';
            const stockVal = detalle ? (Array.isArray(listaProductos) ? (listaProductos.find(p => p.id_producto == detalle.producto_id)?.stock_actual || 0) : 0) : 0;

            const html = `
                <tr>
                    <td>
                        <select class="form-control form-control-sm select-producto" required style="width: 100%;">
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
                        <input type="number" step="0.01" class="form-control form-control-sm precio-input text-right" min="0" value="${precio}" readonly>
                    </td>
                    <td>
                        <input type="number" step="0.01" class="form-control form-control-sm descuento-input text-right" min="0" value="${descuento}" readonly>
                    </td>
                    <td>
                        <input type="number" step="0.01" class="form-control form-control-sm subtotal-input text-right" value="${subtotal}" readonly>
                    </td>
                    <td class="text-center">
                        <button type="button" class="btn btn-danger btn-xs btn-remove-row"><i class="fas fa-trash"></i></button>
                    </td>
                </tr>
            `;

            const newRow = $(html);
            $(tbody).append(newRow);

            initProductoSelect2(newRow.find('.select-producto'));

            if (!detalle) {
                setTimeout(function() {
                    newRow.find('.select-producto').select2('open');
                }, 100);
            }
        };

        // Inicializar filas con los detalles existentes o con una fila nueva
        if (detallesFactura.length > 0) {
            $('#detallesBody').empty();
            detallesFactura.forEach(function(detalle) {
                window.agregarFilaFactura(detalle);
            });
            calcularTotales();
        } else {
            window.agregarFilaFactura();
        }

        function initClienteSelect2() {
            initSelect2IfAvailable($('#cliente_id'), {
                placeholder: 'Seleccione Cliente...',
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
            css2.href = 'https://cdn.jsdelivr.net/npm/@ttskch/select2-bootstrap4-theme@1.5.2/dist/select2-bootstrap4.min.css';
            document.head.appendChild(css2);

            var script = document.createElement('script');
            script.src = 'https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js';
            script.onload = function() {
                initClienteSelect2();
                // Initialize Select2 on any select-producto already in the DOM!
                $('.select-producto').each(function() {
                    initProductoSelect2($(this));
                });
            };
            document.body.appendChild(script);
        } else {
            initClienteSelect2();
        }

        // Sincronizar estado inicial según condición de pago
        $('#tipo').on('change', function() {
            if ($(this).val() === 'credito') {
                $('#estado').val('pendiente');
            } else {
                $('#estado').val('pagada');
            }
        });

        // Controlar obligatoriedad de Banco Asociado según Método de Pago
        function updateBancoRequired() {
            const metodo = $('#metodo_pago').val();
            const requiredMetodos = ['transferencia', 'pago_movil', 'tarjeta'];
            const $bancoSelect = $('#banco');
            const $bancoLabel = $('label[for="banco"]');

            if (requiredMetodos.includes(metodo)) {
                $bancoSelect.prop('required', true);
                if ($bancoLabel.find('.text-danger').length === 0) {
                    $bancoLabel.append(' <span class="text-danger">*</span>');
                }
            } else {
                $bancoSelect.removeAttr('required');
                $bancoLabel.find('.text-danger').remove();
            }
        }

        $('#metodo_pago').on('change', updateBancoRequired);
        updateBancoRequired();

        // Botón Agregar Fila (Agrega una sola fila limpia)
        $(document).on('click', '#btnAgregarFila', function(e) {
            e.preventDefault();
            if (typeof window.agregarFilaFactura === 'function') {
                window.agregarFilaFactura();
            }
        });

        // Eliminar fila
        $(document).on('click', '.btn-remove-row', function() {
            $(this).closest('tr').remove();
            calcularTotales();
        });

        // Al cambiar el producto seleccionado
        $(document).on('change', '.select-producto', function() {
            const tr = $(this).closest('tr');
            const selectedData = $(this).select2('data');
            const prod = selectedData && selectedData[0] ? selectedData[0] : null;

            if (prod && prod.id) {
                // Check if prod has the custom properties (e.g. from AJAX search)
                let precio = parseFloat(prod.precio);
                let descVal = parseFloat(prod.descuento);
                let stockActual = typeof prod.stock_actual !== 'undefined' ? parseInt(prod.stock_actual) : null;

                // Fallback to local listaProductos if properties are not in the Select2 data object (like preloaded options)
                if (isNaN(precio) || isNaN(descVal) || stockActual === null) {
                    const localProd = (Array.isArray(listaProductos) ? listaProductos : []).find(p => p.id_producto == prod.id);
                    if (localProd) {
                        precio = parseFloat(localProd.precio) || 0;
                        descVal = parseFloat(localProd.descuento) || 0;
                        stockActual = typeof localProd.stock_actual !== 'undefined' ? parseInt(localProd.stock_actual) : 0;
                    } else {
                        precio = precio || 0;
                        descVal = descVal || 0;
                        stockActual = stockActual || 0;
                    }
                }

                tr.find('.stock-lbl').text(stockActual);
                tr.find('.cantidad-input').attr('max', stockActual).val(stockActual > 0 ? 1 : 0);
                tr.find('.precio-input').val(precio.toFixed(2));
                tr.find('.descuento-input').val(descVal.toFixed(2));
                
                const sub = (1 * precio) - descVal;
                tr.find('.subtotal-input').val(sub >= 0 ? sub.toFixed(2) : 0.00);

                // Focus and select the quantity field
                setTimeout(function() {
                    tr.find('.cantidad-input').focus().select();
                }, 100);
            } else {
                tr.find('.stock-lbl').text('0');
                tr.find('.cantidad-input').val(0);
                tr.find('.precio-input').val('0.00');
                tr.find('.descuento-input').val('0.00');
                tr.find('.subtotal-input').val('0.00');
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

            var $form = $(this);
            var actionUrl = $form.attr('action');

            function showError(title, msg) {
                if (typeof Swal !== 'undefined') {
                    Swal.fire(title, msg, 'error');
                } else {
                    alert(title + ': ' + msg);
                }
            }

            // Validar que haya al menos una fila
            if ($('#detallesBody tr').length === 0) {
                showError('Error', 'Debe agregar al menos un producto a la factura.');
                return;
            }

            // Compilar el objeto de envío
            const formObj = {
                cliente_id: $('#cliente_id').val(),
                tipo: $('#tipo').val(),
                metodo_pago: $('#metodo_pago').val(),
                banco: $('#banco').val(),
                fecha: $('#fecha').val(),
                estado: $('#estado').val(),
                numero_factura: $('#numero_factura').val(),
                subtotal: parseFloat($('#inputSubtotal').val()) || 0,
                descuento: parseFloat($('#inputDescuento').val()) || 0,
                impuesto: parseFloat($('#inputImpuesto').val()) || 0,
                total: parseFloat($('#inputTotal').val()) || 0,
                detalles: []
            };

            // Validar cliente
            if (!formObj.cliente_id) {
                showError('Error de Validación', 'Debe seleccionar un cliente.');
                return;
            }

            let validationError = '';

            $('#detallesBody tr').each(function(index, el) {
                const tr = $(el);
                const prodId = tr.find('.select-producto').val();
                const cant = parseInt(tr.find('.cantidad-input').val()) || 0;
                const precio = parseFloat(tr.find('.precio-input').val()) || 0;
                const desc = parseFloat(tr.find('.descuento-input').val()) || 0;
                const sub = parseFloat(tr.find('.subtotal-input').val()) || 0;

                if (!prodId) {
                    validationError = 'Por favor seleccione un producto para todas las filas.';
                    return false; // break each
                }

                if (cant <= 0) {
                    validationError = 'La cantidad debe ser mayor que 0.';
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

            if (validationError) {
                showError('Error de Validación', validationError);
                return;
            }

            if (formObj.detalles.length === 0) {
                showError('Error', 'Debe agregar al menos un producto a la factura.');
                return;
            }

            // Deshabilitar el botón para evitar doble envío
            var $btn = $form.find('button[type="submit"]');
            $btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin mr-1"></i> Procesando...');

            // Envío AJAX
            $.ajax({
                url: actionUrl,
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
                        if (typeof Swal !== 'undefined') {
                            Swal.fire('Factura Guardada', resp.message || 'Factura registrada correctamente.', 'success').then(function() {
                                GoTo('{{ route('facturas.index') }}');
                            });
                        } else {
                            GoTo('{{ route('facturas.index') }}');
                        }
                    } else {
                        showError('Error', resp.message || 'Error desconocido.');
                        $btn.prop('disabled', false).html('<i class="fas fa-save mr-1"></i> Guardar y Procesar Factura');
                    }
                },
                error: function(xhr) {
                    let msg = 'Error al registrar la factura.';
                    try {
                        if (xhr.responseJSON && xhr.responseJSON.message) msg = xhr.responseJSON.message;
                        else if (xhr.responseJSON && xhr.responseJSON.errors) {
                            var errs = xhr.responseJSON.errors;
                            msg = Object.values(errs).map(function(e){ return Array.isArray(e) ? e[0] : e; }).join('\n');
                        }
                    } catch(ex) {}
                    showError('Error (' + xhr.status + ')', msg);
                    $btn.prop('disabled', false).html('<i class="fas fa-save mr-1"></i> Guardar y Procesar Factura');
                }
            });
        });

        function agregarFila(detalle = null) {
            return window.agregarFilaFactura(detalle);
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
    }

    if (window.jQuery) {
        init();
    } else {
        window.addEventListener('DOMContentLoaded', init);
    }
})();
</script>

