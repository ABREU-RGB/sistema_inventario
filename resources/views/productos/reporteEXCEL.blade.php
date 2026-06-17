<table>
    <thead>
        <tr>
            <th colspan="9" style="font-size: 14px; font-weight: bold; text-align: center;">UPTP "J.J. MONTILLA"</th>
        </tr>
        <tr>
            <th colspan="9" style="font-size: 12px; font-weight: bold; text-align: center;">Reporte de Catálogo de Productos</th>
        </tr>
        <tr>
            <th colspan="9" style="font-size: 10px; text-align: center; color: #555555;">Generado el: {{ now()->format('d/m/Y H:i') }}</th>
        </tr>
        <tr></tr>
        <tr style="background-color: #007bff; color: #ffffff; font-weight: bold;">
            <th>Código Barra</th>
            <th>Nombre del Producto</th>
            <th>Marca</th>
            <th>Categoría</th>
            <th>Talla</th>
            <th>Color</th>
            <th>Precio</th>
            <th>Stock Actual</th>
            <th>Stock Mínimo</th>
            <th>Ubicación</th>
            <th>Estado</th>
        </tr>
    </thead>
    <tbody>
        @foreach($productos as $prod)
            <tr>
                <td>{{ $prod->codigo_barra }}</td>
                <td>{{ $prod->nombre }}</td>
                <td>{{ $prod->marca }}</td>
                <td>{{ $prod->categoria }}</td>
                <td style="text-align: center;">{{ $prod->talla }}</td>
                <td>{{ $prod->color }}</td>
                <td style="text-align: right;">{{ number_format($prod->precio, 2) }}</td>
                <td style="text-align: center; font-weight: bold;">{{ $prod->stock_actual ?? 0 }}</td>
                <td style="text-align: center;">{{ $prod->stock_minimo ?? 0 }}</td>
                <td>{{ $prod->ubicacion ?? 'Almacén Principal' }}</td>
                <td style="text-align: center;">{{ $prod->estatus == 1 ? 'Disponible' : 'Descontinuado' }}</td>
            </tr>
        @endforeach
    </tbody>
</table>
