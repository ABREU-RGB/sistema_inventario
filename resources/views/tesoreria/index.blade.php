@extends('adminlte::page')

@section('title', 'Tesorería')

@section('content_header')
    <h1>{{ __('Tesorería') }}</h1>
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
        @include('tesoreria.components.indexContent')
    </div>
@stop

@section('js')
    <script>
        window.routeTesoreriaIndex = '{{ route("tesoreria.index") }}';

        window.generarPDFTesoreria = function(e) {
            e.preventDefault();
            const ini = document.getElementById('rep_fecha_inicio').value;
            const fin = document.getElementById('rep_fecha_fin').value;
            window.open(`/tesoreria/reporte-pdf?fecha_inicio=${ini}&fecha_fin=${fin}`, '_blank');
        };

        window.generarExcelTesoreria = function(e) {
            e.preventDefault();
            const ini = document.getElementById('rep_fecha_inicio').value;
            const fin = document.getElementById('rep_fecha_fin').value;
            window.location.href = `/tesoreria/reporte-excel?fecha_inicio=${ini}&fecha_fin=${fin}`;
        };

        window.filtrarTablaTesoreria = function() {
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
            
            const urlParams = new URLSearchParams(window.location.search);
            const currentBanco = urlParams.get('banco') || '';
            
            let url = `${window.routeTesoreriaIndex}?fecha_inicio=${ini}&fecha_fin=${fin}`;
            if (currentBanco) {
                url += `&banco=${encodeURIComponent(currentBanco)}`;
            }
            fetchAndSwap(url);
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

        // Interceptar formulario de creación de movimiento
        $(document).on('submit', '#createForm', function(e) {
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
                        $('#createModal').modal('hide');
                        $('body').removeClass('modal-open');
                        $('.modal-backdrop').remove();

                        const urlParams = new URLSearchParams(window.location.search);
                        const currentBanco = urlParams.get('banco') || '';
                        let reloadUrl = window.routeTesoreriaIndex;
                        if (currentBanco) {
                            reloadUrl += `?banco=${encodeURIComponent(currentBanco)}`;
                        }

                        fetchAndSwap(reloadUrl, function() {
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
                    let msg = 'Error al registrar el movimiento.';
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
