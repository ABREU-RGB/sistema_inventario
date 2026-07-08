@extends('adminlte::page')

@section('title', 'Inventario')

@section('content_header')
    <h1>{{ __('Inventario') }}</h1>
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
        @include('inventario.components.indexContent')
    </div>
@stop

@section('js')
    <script>
        window.routeInventarioIndex = '{{ route("inventario.index") }}';

        function initSelect2() {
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
                    $('#producto_id').select2({
                        placeholder: 'Seleccione producto...',
                        allowClear: true,
                        theme: 'bootstrap4',
                        dropdownParent: $('#ajusteModal')
                    });
                };
                document.body.appendChild(script);
            } else {
                $('#producto_id').select2({
                    placeholder: 'Seleccione producto...',
                    allowClear: true,
                    theme: 'bootstrap4',
                    dropdownParent: $('#ajusteModal')
                });
            }
        }

        // Initialize select2 when modal is shown or loaded
        $(document).ready(function() {
            initSelect2();
        });

        // Re-init on AJAX reloads
        $(document).ajaxComplete(function() {
            if ($('#producto_id').length && !$('#producto_id').hasClass("select2-hidden-accessible")) {
                initSelect2();
            }
        });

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
            if (target) target.innerHTML = html;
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
                
                $('#FormOpen').val(0);
                if (typeof onDone === 'function') onDone();
            }).fail(function() {
                Swal.fire('Error', 'No se pudo cargar el contenido.', 'error');
            });
        }

        function GoTo(url) {
            fetchAndSwap(url);
        }

        // Cargar Historial dinámicamente en modal
        function verHistorial(inventarioId) {
            const $body = $('#historialModalBody');
            $body.html('<div class="text-center py-5"><i class="fas fa-spinner fa-spin fa-2x text-primary"></i><p class="mt-2">Cargando movimientos...</p></div>');
            $('#historialModal').modal('show');

            $.ajax({
                url: `/inventario/${inventarioId}/historial`,
                method: 'GET',
                success: function(resp) {
                    if (resp.status === 'success') {
                        $('#historialProductoNombre').text(resp.inventario.producto_nombre);
                        $('#historialProductoCodigo').text(resp.inventario.codigo_barra);
                        
                        let html = `
                            <table class="table table-sm table-bordered table-striped">
                                <thead class="bg-dark text-white">
                                    <tr>
                                        <th>Fecha</th>
                                        <th>Movimiento</th>
                                        <th>Cant. Anterior</th>
                                        <th>Cantidad</th>
                                        <th>Cant. Final</th>
                                        <th>Referencia</th>
                                        <th>Observación</th>
                                    </tr>
                                </thead>
                                <tbody>
                        `;

                        if (resp.historial.length === 0) {
                            html += '<tr><td colspan="7" class="text-center text-muted">No hay movimientos registrados.</td></tr>';
                        } else {
                            resp.historial.forEach(mov => {
                                const badge = mov.tipo_movimiento === 'entrada' ? 'badge-success' : 'badge-danger';
                                const sign = mov.tipo_movimiento === 'entrada' ? '+' : '-';
                                html += `
                                    <tr>
                                        <td>${mov.fecha}</td>
                                        <td class="text-center"><span class="badge ${badge}">${mov.tipo_movimiento.toUpperCase()}</span></td>
                                        <td class="text-center">${mov.cantidad_anterior}</td>
                                        <td class="text-center font-weight-bold text-${mov.tipo_movimiento === 'entrada' ? 'success' : 'danger'}">${sign}${mov.movimiento}</td>
                                        <td class="text-center font-weight-bold">${mov.cantidad_final}</td>
                                        <td>${mov.referencia || ''}</td>
                                        <td>${mov.observacion || ''}</td>
                                    </tr>
                                `;
                            });
                        }

                        html += '</tbody></table>';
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

        // Interceptar formulario de ajuste
        $(document).on('submit', '#ajusteForm', function(e) {
            e.preventDefault();

            const $form = $(this);
            const formData = new FormData(this);
            const csrf = $('meta[name="csrf-token"]').attr('content');
            const url = $form.attr('action');

            $.ajax({
                    url: url,
                    method: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': csrf,
                        'Accept': 'application/json'
                    }
                })
                .done(function(resp) {
                    if (resp && resp.status === 'success') {
                        $('#ajusteModal').modal('hide');
                        $('body').removeClass('modal-open');
                        $('.modal-backdrop').remove();

                        fetchAndSwap(window.routeInventarioIndex, function() {
                            Swal.fire({
                                icon: 'success',
                                title: 'Éxito',
                                text: resp.message
                            });
                        });
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: resp?.message || 'Error desconocido.'
                        });
                    }
                })
                .fail(function(xhr) {
                    let msg = 'Error al procesar la solicitud.';
                    if (xhr.responseJSON?.message) msg = xhr.responseJSON.message;

                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: msg
                    });
                });
        });
    </script>
@endsection
