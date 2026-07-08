<table style="border-collapse: collapse; width: 100%; font-family: Arial, sans-serif;">
    <thead>
        <tr>
            <th colspan="9" style="font-size: 16px; font-weight: bold; text-align: center; padding: 10px 0; background-color: #1f4e79; color: #ffffff; border: 1px solid #d9d9d9;">UPTP "J.J. MONTILLA"</th>
        </tr>
        <tr>
            <th colspan="9" style="font-size: 13px; font-weight: bold; text-align: center; padding: 8px 0; background-color: #285a8e; color: #ffffff; border-right: 1px solid #d9d9d9; border-left: 1px solid #d9d9d9;">Reporte de Control de Inventario</th>
        </tr>
        <tr>
            <th colspan="9" style="font-size: 10px; text-align: center; color: #333333; padding: 6px 0; background-color: #dbe5f1; border: 1px solid #d9d9d9;">Generado el: {{ now()->format('d/m/Y H:i') }}</th>
        </tr>
        <tr>
            <th colspan="9" style="height: 12px; border-bottom: 1px solid #d9d9d9;"></th>
        </tr>
        <tr>
            <th style="border: 1px solid #d9d9d9; padding: 8px; background-color: #007bff; color: #ffffff; text-align: left;">Código Barra</th>
            <th style="border: 1px solid #d9d9d9; padding: 8px; background-color: #007bff; color: #ffffff; text-align: left;">Producto</th>
            <th style="border: 1px solid #d9d9d9; padding: 8px; background-color: #007bff; color: #ffffff; text-align: left;">Marca</th>
            <th style="border: 1px solid #d9d9d9; padding: 8px; background-color: #007bff; color: #ffffff; text-align: left;">Categoría</th>
            <th style="border: 1px solid #d9d9d9; padding: 8px; background-color: #007bff; color: #ffffff; text-align: right;">Precio Unitario</th>
            <th style="border: 1px solid #d9d9d9; padding: 8px; background-color: #007bff; color: #ffffff; text-align: center;">Stock Actual</th>
            <th style="border: 1px solid #d9d9d9; padding: 8px; background-color: #007bff; color: #ffffff; text-align: center;">Stock Mínimo</th>
            <th style="border: 1px solid #d9d9d9; padding: 8px; background-color: #007bff; color: #ffffff; text-align: left;">Ubicación</th>
            <th style="border: 1px solid #d9d9d9; padding: 8px; background-color: #007bff; color: #ffffff; text-align: center;">Estado Existencia</th>
        </tr>
    </thead>
    <tbody>
        @foreach($inventarios as $inv)
            <tr>
                <td style="border: 1px solid #d9d9d9; padding: 8px;">{{ $inv->codigo_barra }}</td>
                <td style="border: 1px solid #d9d9d9; padding: 8px;">{{ $inv->producto_nombre }}</td>
                <td style="border: 1px solid #d9d9d9; padding: 8px;">{{ $inv->marca }}</td>
                <td style="border: 1px solid #d9d9d9; padding: 8px;">{{ $inv->categoria }}</td>
                <td style="text-align: right; border: 1px solid #d9d9d9; padding: 8px;">{{ number_format($inv->precio, 2) }}</td>
                <td style="text-align: center; font-weight: bold; border: 1px solid #d9d9d9; padding: 8px;">{{ $inv->stock_actual }}</td>
                <td style="text-align: center; border: 1px solid #d9d9d9; padding: 8px;">{{ $inv->stock_minimo ?? 0 }}</td>
                <td style="border: 1px solid #d9d9d9; padding: 8px;">{{ $inv->ubicacion ?? 'Almacén Principal' }}</td>
                <td style="text-align: center; border: 1px solid #d9d9d9; padding: 8px;">
                    @if ($inv->stock_actual <= 0)
                        Agotado
                    @elseif ($inv->stock_actual <= ($inv->stock_minimo ?? 0))
                        Stock Bajo
                    @else
                        Stock Correcto
                    @endif
                </td>
            </tr>
        @endforeach
    </tbody>
</table>
