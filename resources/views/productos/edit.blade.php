@extends('adminlte::page')

@section('title', 'Editar Producto')

@section('content_header')
    <h1>{{ __('Editar Producto') }}</h1>
@stop

@section('content')
    <div id="content-wrapper">
        @include('productos.components.editContent')
    </div>
@stop

@section('js')
    <script>
        function toggleMedidasField(checkbox, prefix = '') {
            const divMedidas = document.getElementById(prefix + 'div_medidas');
            if (divMedidas) {
                if (checkbox.checked) {
                    divMedidas.classList.remove('d-none');
                } else {
                    divMedidas.classList.add('d-none');
                    const inputs = divMedidas.querySelectorAll('input');
                    inputs.forEach(input => input.value = '');
                }
            }
            updateMedidaType(prefix);
        }

        function updateMedidaType(prefix = '') {
            const categoriaInput = document.getElementById(prefix + 'categoria');
            const divTalla = document.getElementById(prefix + 'div_talla');
            const divPeso = document.getElementById(prefix + 'div_peso');
            const checkbox = document.getElementById(prefix + 'tiene_medidas');
            if (!categoriaInput || !divTalla || !divPeso || !checkbox) return;

            const categoria = categoriaInput.value.trim().toLowerCase();
            const isCalzado = categoria === 'calzado' || categoria.includes('calzado');
            const campoVisible = checkbox.checked;

            if (!campoVisible) {
                divTalla.classList.add('d-none');
                divPeso.classList.add('d-none');
                return;
            }

            if (isCalzado) {
                divTalla.classList.remove('d-none');
                divPeso.classList.add('d-none');
            } else {
                divTalla.classList.add('d-none');
                divPeso.classList.remove('d-none');
            }
        }

        document.addEventListener('DOMContentLoaded', function() {
            const checkbox = document.getElementById('tiene_medidas');
            if (checkbox) toggleMedidasField(checkbox);
            updateMedidaType('');
        });

        document.addEventListener('change', function(event) {
            if (event.target.matches('input[type="checkbox"][name="tiene_medidas"]')) {
                toggleMedidasField(event.target);
            }
            if (event.target.matches('input[type="text"][id$="categoria"]')) {
                updateMedidaType('');
            }
        });
    </script>
@stop
