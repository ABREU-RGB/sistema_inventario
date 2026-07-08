<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reporte de Producto</title>
    <style>
        @page {
            margin: 100px 20px 40px 20px;
        }
        body {
            font-family: 'DejaVu Sans', Arial, sans-serif;
            font-size: 12px;
            color: #333;
        }
        #header {
            position: fixed;
            top: -90px;
            left: 0;
            right: 0;
            height: 80px;
            border-bottom: 2px solid #007bff;
        }
        .header-table {
            width: 100%;
        }
        .header-title {
            font-size: 16px;
            font-weight: bold;
            color: #007bff;
            margin-bottom: 5px;
        }
        .header-subtitle {
            font-size: 12px;
            color: #555;
        }
        .content {
            margin-top: 20px;
        }
        .box {
            border: 1px solid #dee2e6;
            border-radius: 5px;
            padding: 15px;
            margin-bottom: 15px;
        }
        .box h2 {
            font-size: 14px;
            margin-bottom: 10px;
            color: #007bff;
        }
        .info-row {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }
        .info-cell {
            width: calc(50% - 10px);
            margin-bottom: 8px;
        }
        .label {
            font-weight: bold;
            color: #333;
        }
        .value {
            margin-top: 3px;
            color: #555;
        }
        .table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        .table th,
        .table td {
            border: 1px solid #dee2e6;
            padding: 8px;
            text-align: left;
        }
        .table th {
            background-color: #007bff;
            color: #ffffff;
            font-weight: bold;
        }
        #footer {
            position: fixed;
            bottom: -30px;
            left: 0;
            right: 0;
            height: 25px;
            font-size: 9px;
            color: #777;
            text-align: center;
            border-top: 1px solid #dee2e6;
            padding-top: 5px;
        }
    </style>
</head>
<body>
    <div id="header">
        <table class="header-table">
            <tr>
                <td style="width: 100%; vertical-align: middle; padding-left: 10px;">
                    <div class="header-title">UPTP "J.J. MONTILLA"</div>
                    <div class="header-subtitle">Reporte del Producto: {{ $producto->nombre }}</div>
                </td>
            </tr>
        </table>
    </div>

    <div class="content">
        <div class="box">
            <h2>Detalles del Producto</h2>
            <div class="info-row">
                <div class="info-cell">
                    <div class="label">Nombre</div>
                    <div class="value">{{ $producto->nombre }}</div>
                </div>
                <div class="info-cell">
                    <div class="label">Código de Barra</div>
                    <div class="value">{{ $producto->codigo_barra }}</div>
                </div>
                <div class="info-cell">
                    <div class="label">Marca</div>
                    <div class="value">{{ $producto->marca }}</div>
                </div>
                <div class="info-cell">
                    <div class="label">Categoría</div>
                    <div class="value">{{ $producto->categoria }}</div>
                </div>
                <div class="info-cell">
                    <div class="label">Talla</div>
                    <div class="value">{{ $producto->talla ?: '-' }}</div>
                </div>
                <div class="info-cell">
                    <div class="label">Color</div>
                    <div class="value">{{ $producto->color ?: '-' }}</div>
                </div>
                <div class="info-cell">
                    <div class="label">Alto</div>
                    <div class="value">{{ $producto->alto ? $producto->alto . ' cm' : '-' }}</div>
                </div>
                <div class="info-cell">
                    <div class="label">Ancho</div>
                    <div class="value">{{ $producto->ancho ? $producto->ancho . ' cm' : '-' }}</div>
                </div>
                <div class="info-cell">
                    <div class="label">Precio</div>
                    <div class="value">${{ number_format($producto->precio, 2) }}</div>
                </div>
                <div class="info-cell">
                    <div class="label">Descuento</div>
                    <div class="value">${{ number_format($producto->descuento ?? 0, 2) }}</div>
                </div>
                <div class="info-cell">
                    <div class="label">Stock Actual</div>
                    <div class="value">{{ $producto->stock_actual ?? 0 }}</div>
                </div>
                <div class="info-cell">
                    <div class="label">Estado</div>
                    <div class="value">{{ $producto->estatus == 1 ? 'Disponible' : 'Descontinuado' }}</div>
                </div>
                <div class="info-cell">
                    <div class="label">Creado el</div>
                    <div class="value">{{ $producto->created_at }}</div>
                </div>
            </div>
        </div>
    </div>

    <div id="footer">
        Reporte generado el {{ now()->format('d/m/Y H:i') }}
    </div>

    <script type="text/php">
        if (isset($pdf)) {
            $font = $fontMetrics->get_font('DejaVu Sans, Arial, sans-serif');
            $pdf->page_text(520, 820, "Página {PAGE_NUM} de {PAGE_COUNT}", $font, 8);
        }
    </script>
</body>
</html>
