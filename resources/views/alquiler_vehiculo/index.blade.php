@extends('layouts.admin')

@section('title', 'Gestión de Alquileres')

@section('content_header')
    <h1>{{ __('Panel de Alquileres') }}</h1>
@stop

@section('contenido_vista')
    {{-- 
        Semáforo de Estado: 
        Este input oculto nos dice si hay un formulario (crear/editar) abierto (1) o no (0).
        Sirve para advertirle al usuario si intenta salir sin guardar los cambios. 
    --}}
    <input type="hidden" id="FormOpen" value="0">
    
    {{-- 
        CONTENEDOR PRINCIPAL:
        Aquí es donde . JavaScript borrará e inyectará HTML 
        dentro de este div sin que la página web parpadee o se recargue.
    --}}
    <div id="content-wrapper">
        @if (session('success'))
            <div class="alert alert-success alert-dismissible shadow-sm">
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                <h5><i class="icon fas fa-check"></i> ¡Éxito!</h5>
                {{ session('success') }}
            </div>
        @endif
        
        {{-- Al entrar por primera vez, cargamos la tabla por defecto --}}
        @include('alquiler_vehiculo.table')
    </div>
@stop



@push('js')
    {{-- 1. Nos aseguramos de que la librería de alertas (SweetAlert2) esté cargada localmente --}}
    <script src="{{ asset('js/sweetalert2.all.min.js') }}"></script>

<script>
/**
 * ============================================================================
 * MÓDULO GLOBAL DE GESTIÓN DE PRÉSTAMOS (Cerebro de la SPA)
 * Explicación para la clase: 
 * En lugar de recargar toda la página web (lo cual es lento), usamos AJAX 
 * para pedirle al servidor (Laravel) solo los pedazos de la vista que necesitamos.
 * ============================================================================
 */

(function(window, document) {

    /**
     * FUNCIÓN: inyectarContenido
     * Agarra el HTML que nos manda el servidor y lo pega dentro del contenedor principal.
     */
    window.inyectarContenido = function(html) {
        const $target = $('#content-wrapper');
        if ($target.length) {
            $target.html(html);
        }
    };

    /**
     * FUNCIÓN: consultarUrlAjax (El motor del sistema)
     * Viaja al servidor de forma invisible, trae el formulario o la tabla, lo pinta en 
     * pantalla y cambia la URL del navegador para que el usuario pueda usar el botón de "Atrás".
     */
    window.consultarUrlAjax = function(url, onDone) {
        $.ajax({
            url: url,
            method: 'GET',
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        }).done(function(data) {
            
            window.inyectarContenido(data); // Pintamos el HTML
            
            // Truco SPA: Cambiamos la URL de arriba en el navegador sin recargar la página
            history.pushState({ urlPath: window.location.pathname }, document.title, url);

            // Como metimos HTML nuevo, necesitamos encender los botones de nuevo
            if (typeof window.inicializarFormularioAlquilerCreacion === 'function') {
                try { window.inicializarFormularioAlquilerCreacion(); } catch (e) { console.error("Falla Creacion:", e); }
            }
            if (typeof window.inicializarFormularioAlquilerEdicion === 'function') {
                try { window.inicializarFormularioAlquilerEdicion(); } catch (e) { console.error("Falla Edicion:", e); }
            }
            if (typeof window.inicializarEventosTabla === 'function') {
                try { window.inicializarEventosTabla(); } catch (e) { console.error("Falla Tabla:", e); }
            }

            // Revisamos si la URL a la que fuimos es un formulario (create o edit)
            // Si es así, prendemos el semáforo (1). Si es la tabla, lo apagamos (0).
            const esFormulario = /\/(create|edit)\b/.test(url);
            $('#FormOpen').val(esFormulario ? 1 : 0);

            if (typeof onDone === 'function') onDone();

        }).fail(function() {
            const errorMsg = 'Error de conexión con el servidor.';
            if (typeof Swal !== 'undefined') Swal.fire('Error', errorMsg, 'error');
            else alert(errorMsg);
        });
    };

    /**
     * FUNCIÓN: solicitarUrl
     * Esta función actúa como un "Guardaespaldas". Si el usuario le da click a "Cancelar" 
     * o intenta irse a otra sección mientras tiene un formulario abierto, le lanzamos 
     * una alerta para evitar que pierda sus datos.
     */
    window.solicitarUrl = function(url) {
        const formularioAbierto = $('#FormOpen').val() == 1;
        
        if (formularioAbierto && typeof Swal !== 'undefined') {
            Swal.fire({
                title: '¿Abandonar el formulario?',
                text: 'Si sales ahora, todos los datos que no hayas guardado se perderán.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Sí, salir',
                cancelButtonText: 'Cancelar y quedarme'
            }).then((result) => {
                if (result.isConfirmed) {
                    $('#FormOpen').val(0); // Apagamos el semáforo y lo dejamos salir
                    window.consultarUrlAjax(url);
                }
            });
        } else {
            // Si no había formulario abierto, lo dejamos pasar directamente
            window.consultarUrlAjax(url);
        }
    };

    /**
     * FUNCIÓN: popstate (Manejo de Botones del Navegador)
     * Si el usuario usa las flechas de "Atrás" o "Adelante" del propio Chrome/Firefox,
     * detectamos ese evento y cargamos la pantalla correcta por AJAX.
     */
    window.addEventListener('popstate', function(event) {
        if (event.state && event.state.urlPath) {
            $.ajax({
                url: window.location.pathname + window.location.search,
                method: 'GET',
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            }).done(function(data) { 
                window.inyectarContenido(data); 
                if (typeof window.inicializarEventosTabla === 'function') {
                    try { window.inicializarEventosTabla(); } catch (e) { console.error("Falla Popstate:", e); }
                }
            });
        }
    });

    /**
     * ============================================================================
     * LÓGICA DE FORMULARIOS: AUTOCOMPLETADO Y FILTROS DE INVENTARIO
     * Se usa tanto al Crear como al Editar un alquiler.
     * ============================================================================
     */

    /**
     * Actualiza visualmente el botón de "Quitar vehículo" en los formularios.
     * Si solo queda 1 fila de vehículo, desactiva el botón (porque no puedes hacer un alquiler vacío).
     */
    window.actualizarBotonesEliminarVehiculo = function() {
        const $items = $('.vehiculo-item');
        $items.each(function() {
            const $btn = $(this).find('.btn-eliminar-vehiculo');
            if ($items.length === 1) {
                $btn.prop('disabled', true).addClass('disabled');
            } else {
                $btn.prop('disabled', false).removeClass('disabled');
            }
        });
    };

    /**
     * FUNCIÓN: activarAutocompletado
     * Es el "Buscador Inteligente". Llama al Controlador para traer los últimos 5 
     * registros si está vacío, o filtra si el usuario escribe algo.
     */
    window.activarAutocompletado = function(selector) {
        
        // Cuando el usuario hace click en el input de buscar vehículo/estudiante
        $(document).off('focus', selector).on('focus', selector, function() {
            ejecutarBusquedaSugerencias($(this), ""); 
        });

        // Cuando el usuario empieza a escribir
        $(document).off('input', selector).on('input', selector, function() {
            let term = $(this).val();
            // Solo buscamos si borró todo o si escribió al menos 2 letras
            if (term.length >= 2 || term.length === 0) {
                ejecutarBusquedaSugerencias($(this), term);
            }
        });

        // Petición al servidor (va a PrestamoController@buscarVehiculos o buscarEstudiantes)
        function ejecutarBusquedaSugerencias($input, query) {
            const url = $input.attr('data-url');
            const $resContainer = $input.siblings('.res-busqueda');

            $.getJSON(url, { q: query }, function(data) {
                // Excluimos los vehículos que ya fueron seleccionados en otras filas
                if ($input.hasClass('busqueda-vehiculo')) {
                    const $currentHidden = $input.siblings('.id-vehiculo-oculto');
                    const idsSeleccionados = [];
                    $('.id-vehiculo-oculto').not($currentHidden).each(function() {
                        const val = $(this).val();
                        if (val) idsSeleccionados.push(parseInt(val, 10));
                    });
                    data = data.filter(item => !idsSeleccionados.includes(parseInt(item.id, 10)));
                }

                $resContainer.empty().show();
                if (data.length > 0) {
                    const label = query === "" ? "Últimos disponibles agregados:" : "Resultados encontrados:";
                    $resContainer.append(`<div class="px-2 py-1 bg-light small text-primary font-weight-bold border-bottom">${label}</div>`);
                    
                    data.forEach(item => {
                        $resContainer.append(`<div class="res-item p-2 border-bottom text-dark" data-id="${item.id}" data-precio="${item.precio_por_hora || 0}" style="cursor:pointer;">${item.text}</div>`);
                    });
                } else {
                    $resContainer.append('<div class="p-2 text-danger small">No hay resultados o no hay stock disponible.</div>');
                }
            });
        }

        // Cuando el usuario elige una opción de la lista
        $(document).off('click', '.res-item').on('click', '.res-item', function() {
            const $item = $(this);
            const $container = $item.closest('.position-relative');
            const $inputTexto = $container.find('input[type="text"]');
            const $inputOculto = $inputTexto.hasClass('busqueda-vehiculo')
                ? $container.find('input.id-vehiculo-oculto')
                : $container.find('input.id-estudiante-oculto');
            const id = $item.data('id');
            const text = $item.text();

            // Evitar que seleccione el mismo vehículo dos veces en el mismo alquiler
            if ($inputTexto.hasClass('busqueda-vehiculo')) {
                let repetido = false;
                $('.id-vehiculo-oculto').not($inputOculto).each(function() { 
                    if ($(this).val() == id) {
                        repetido = true;
                    }
                });

                if (repetido) {
                    if (typeof Swal !== 'undefined') Swal.fire('Aviso', 'Ya agregaste este vehículo a la lista. Mejor ajusta las horas en esa fila.', 'warning');
                    $item.parent().hide(); 
                    return; 
                }
            }

            // Si todo está bien, guardamos el ID oculto y mostramos el texto en el input
            $inputTexto.val(text);
            $inputOculto.val(id);
            $item.parent().hide(); 

            const precioPorHora = parseFloat($item.data('precio') || 0);
            const $fila = $container.closest('.vehiculo-item');
            $fila.find('.precio_por_hora_oculto').val(precioPorHora);
            $fila.find('.precio-por-hora').val(precioPorHora.toFixed(2));
            window.recalcularFilaVehiculo($fila);
        });
    };

    // Si el usuario da click en cualquier otro lado de la pantalla, cerramos la lista de resultados
    $(document).on('click', function(e) {
        if (!$(e.target).closest('.position-relative').length) {
            $('.res-busqueda').hide();
        }
    });

    /**
     * Disparador inicial
     */
    function inicializarModuloPrincipal() {
        if (typeof $ === 'undefined') {
            setTimeout(inicializarModuloPrincipal, 100); 
            return;
        }

        $(document).ready(function() {
            if (typeof window.inicializarEventosTabla === 'function') {
                try { window.inicializarEventosTabla(); } catch (e) { console.error("Falla ready:", e); }
            }
        });
    }

    inicializarModuloPrincipal(); 

})(window, document);
</script>
@endpush