<script>
        // 1. CAMBIO AQUÍ: Nombre de la variable y la ruta de Laravel
        window.routeViviendaIndex = "{{ route('vivienda.index') }}";

        // Muestra un alert de éxito
        function showSuccessAlert(message) {
            const container = document.querySelector('.col-md-12') || document.body;
            const existing = container.querySelector('.alert.alert-success.alert-dismissible[data-js-success]');
            if (existing) {
                const msgEl = existing.querySelector('.js-success-message');
                if (msgEl) msgEl.textContent = message;
                return;
            }

            const wrapper = document.createElement('div');
            wrapper.innerHTML = `
            <div class="alert alert-success alert-dismissible" data-js-success="1">
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                <h5><i class="icon fas fa-check"></i> ¡Éxito!</h5>
                <span class="js-success-message">${message}</span>
            </div>
            `;
            container.insertBefore(wrapper.firstElementChild, container.firstChild);
        }

        // Recarga con Ajax solo la sección de la tabla
        function reloadTable() {
            const table = document.querySelector('#example1');
            if (!table) return;

            fetch(window.location.href, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(res => res.text())
            .then(html => {
                const parser = new DOMParser();
                const doc = parser.parseFromString(html, 'text/html');
                const newTbody = doc.querySelector('#example1 tbody');
                const oldTbody = table.querySelector('tbody');
                if (newTbody && oldTbody) {
                    oldTbody.innerHTML = newTbody.innerHTML;
                }
            })
            .catch(err => console.error('Error al recargar la tabla:', err));
        }

        // --- Navegación dinámica sin spinner ---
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
                    urlPath: url
                }, document.title, url);
                
                // Marcar estado de formulario según URL (create o edit)
                if (/\/create(\b|\/|\?|$)/.test(url) || /\/edit(\b|\/|\?|$)/.test(url)) {
                    $('#FormOpen').val(1);
                } else {
                    $('#FormOpen').val(0);
                }
                if (typeof onDone === 'function') onDone();
            }).fail(function() {
                if (typeof Swal !== 'undefined') {
                    Swal.fire('Error', 'No se pudo cargar el contenido.', 'error');
                } else {
                    alert('No se pudo cargar el contenido.');
                }
            });
        }

        // Permite redirigir a otra url usando AJAX
        function GoTo(url) {
            var formOpenVal = $('#FormOpen').val();
            if (formOpenVal == 1 && typeof Swal !== 'undefined') {
                Swal.fire({
                    title: '¿Quiere salir de esta pantalla?',
                    text: '¡Esta acción causará que se pierdan los datos del formulario!',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Sí, salir',
                    cancelButtonText: 'No, cancelar'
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

        // Función para el botón cancelar en los formularios
        function cancelarRegistro() {
            // 2. CAMBIO AQUÍ: Llamar a la nueva variable
            GoTo(window.routeViviendaIndex);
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

        // Captura el evento del botón guardar o actualizar
        $(document).on('submit', '.createForm, .editForm', function(e) {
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
                    if (typeof fetchAndSwap === 'function') {
                        // 3. CAMBIO AQUÍ: Llamar a la nueva variable para que regrese al index de vivienda
                        fetchAndSwap(window.routeViviendaIndex, function() {
                            Swal.fire({
                                icon: 'success',
                                title: 'Éxito',
                                text: resp.message
                            });
                        });
                    } else {
                        Swal.fire({
                            icon: 'success',
                            title: 'Éxito',
                            text: resp.message
                        // 4. CAMBIO AQUÍ (por si falla fetchAndSwap)
                        }).then(() => window.location.href = window.routeViviendaIndex);
                    }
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


