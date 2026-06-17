<table>
    <thead>
        <tr>
            <th colspan="8" style="font-size: 14px; font-weight: bold; text-align: center;">UPTP "J.J. MONTILLA"</th>
        </tr>
        <tr>
            <th colspan="8" style="font-size: 12px; font-weight: bold; text-align: center;">Reporte de Control de Inventario</th>
        </tr>
        <tr>
            <th colspan="8" style="font-size: 10px; text-align: center; color: #555555;">Generado el: {{ now()->format('d/m/Y H:i') }}</th>
        </tr>
        <tr></tr>
        <tr style="background-color: #007bff; color: #ffffff; font-weight: bold;">
            <th>Código Barra</th>
            <th>Producto</th>
            <th>Marca</th>
            <th>Categoría</th>
            <th>Precio Unitario</th>
            <th>Stock Actual</th>
            <th>Stock Mínimo</th>
            <th>Ubicación</th>
            <th>Estado Existencia</th>
        </tr>
    </thead>
    <tbody>
        @foreach($inventarios as $inv)
            <tr>
                <td>{{ $inv->codigo_barra }}</td>
                <td>{{ $inv->producto_nombre }}</td>
                <td>{{ $inv->marca }}</td>
                <td>{{ $inv->categoria }}</td>
                <td style="text-align: right;">{{ number_format($inv->precio, 2) }}</td>
                <td style="text-align: center; font-weight: bold;">{{ $inv->stock_actual }}</td>
                <td style="text-align: center;">{{ $inv->stock_minimo }}</td>
                <td>{{ $inv->ubicacion }}</td>
                <td style="text-align: center;">
                    @if ($inv->stock_actual <= 0)
                        Agotado
                    @elseif ($inv->stock_actual <= $inv->stock_minimo)
                        Stock Bajo
                    @else
                        Stock Correcto
                    @endif
                </td>
            </tr>
        @endforeach
    </tbody>
</table>
