<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reporte de Control de Inventario</title>
    <style>
        @page {
            margin: 120px 20px 40px 20px;
        }
        :root {
            --primary: #007bff;
            --primary-dark: #0056b3;
            --gray-light: #f8f9fa;
            --gray-medium: #e9ecef;
            --text-dark: #333333;
        }
        body {
            font-family: 'DejaVu Sans', Arial, sans-serif;
            font-size: 11px;
            line-height: 1.4;
            color: var(--text-dark);
        }
        #header {
            position: fixed;
            top: -100px;
            left: 0px;
            right: 0px;
            height: 75px;
            border-bottom: 3px solid var(--primary);
            padding-bottom: 10px;
        }
        .header-table {
            width: 100%;
        }
        .header-cell {
            vertical-align: middle;
        }
        .header-title {
            font-size: 16px;
            font-weight: bold;
            color: var(--primary-dark);
            margin: 0;
        }
        .header-subtitle {
            font-size: 11px;
            color: #666;
            margin: 2px 0 0 0;
        }
        #footer {
            position: fixed;
            bottom: -30px;
            left: 0px;
            right: 0px;
            height: 25px;
            font-size: 9px;
            border-top: 1px solid var(--gray-medium);
            padding-top: 5px;
            text-align: center;
            color: #777;
        }
        .filtros-info {
            background-color: var(--gray-light);
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 15px;
            border-left: 4px solid var(--primary);
        }
        .filtros-info h2 {
            font-size: 12px;
            margin: 0 0 4px 0;
            color: var(--primary-dark);
        }
        .table-container {
            width: 100%;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 10px;
        }
        thead {
            background-color: var(--primary-dark);
            color: white;
        }
        th {
            padding: 8px 6px;
            text-align: left;
            font-weight: bold;
            border: 1px solid var(--primary-dark);
        }
        td {
            padding: 8px 6px;
            border-bottom: 1px solid var(--gray-medium);
        }
        tbody tr:nth-child(even) {
            background-color: var(--gray-light);
        }
        .badge {
            padding: 2px 5px;
            border-radius: 4px;
            font-size: 8px;
            font-weight: bold;
        }
        .badge-success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        .badge-warning {
            background-color: #fff3cd;
            color: #856404;
            border: 1px solid #ffeeba;
        }
        .badge-danger {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        .text-center {
            text-align: center;
        }
        .text-right {
            text-align: right;
        }
        .font-weight-bold {
            font-weight: bold;
        }
        .text-danger {
            color: #dc3545;
        }
        .text-success {
            color: #28a745;
        }
    </style>
</head>
<body>
    <div id="header">
        <table class="header-table">
            <tr>
                <td class="header-cell" style="width: 15%; vertical-align: middle;">
                    <div style="font-weight: bold; font-size: 18px; color: var(--primary-dark);">UPTP</div>
                    <div style="font-size: 10px; color: #555;">Inventario</div>
                </td>
                <td class="header-cell" style="width: 85%; padding-left: 10px;">
                    <div class="header-title">UPTP "J.J. MONTILLA"</div>
                    <div class="header-subtitle">Reporte Oficial de Control de Inventario</div>
                </td>
            </tr>
        </table>
    </div>

    <div class="content">
        <div class="filtros-info">
            <h2>Inventario de Existencias</h2>
            <div>Filtro de búsqueda: <strong>{{ $buscar ?? 'Ninguno (Todo el inventario)' }}</strong></div>
        </div>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Cód. Barra</th>
                        <th>Producto</th>
                        <th>Marca</th>
                        <th>Categoría</th>
                        <th class="text-right">Precio Unitario</th>
                        <th class="text-center">Stock Actual</th>
                        <th class="text-center">Stock Mínimo</th>
                        <th>Ubicación</th>
                        <th class="text-center">Alerta de Existencia</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($data as $inv)
                        <tr>
                            <td><code>{{ $inv->codigo_barra }}</code></td>
                            <td>{{ $inv->producto_nombre }}</td>
                            <td>{{ $inv->marca }}</td>
                            <td>{{ $inv->categoria }}</td>
                            <td class="text-right">${{ number_format($inv->precio, 2) }}</td>
                            <td class="text-center font-weight-bold {{ $inv->stock_actual <= ($inv->stock_minimo ?? 0) ? 'text-danger' : 'text-success' }}">
                                {{ $inv->stock_actual }}
                            </td>
                            <td class="text-center">{{ $inv->stock_minimo ?? 0 }}</td>
                            <td>{{ $inv->ubicacion ?? 'Almacén Principal' }}</td>
                            <td class="text-center">
                                @if ($inv->stock_actual <= 0)
                                    <span class="badge badge-danger">Agotado</span>
                                @elseif ($inv->stock_actual <= ($inv->stock_minimo ?? 0))
                                    <span class="badge badge-warning">Stock Bajo</span>
                                @else
                                    <span class="badge badge-success">Stock Correcto</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center" style="padding: 20px;">No se encontraron productos en el inventario.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div id="footer">
        UPTP "J.J. MONTILLA" • Reporte generado el {{ now()->format('d/m/Y H:i') }}
    </div>

    <script type="text/php">
        if (isset($pdf)) {
            $pdf->page_text(520, 800, "Página {PAGE_NUM} de {PAGE_COUNT}", $fontMetrics->get_font("DejaVu Sans, Arial, sans-serif"), 8);
        }
    </script>
</body>
</html>
