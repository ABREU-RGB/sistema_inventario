<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Factura {{ $factura->numero_factura }}</title>
    <style>
        @page {
            margin: 120px 20px 50px 20px;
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
            font-size: 10px;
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
            border-collapse: collapse;
        }
        .header-cell {
            vertical-align: middle;
            border: none;
            padding: 0;
        }
        .header-title {
            font-size: 16px;
            font-weight: bold;
            color: var(--primary-dark);
            margin: 0;
        }
        .header-subtitle {
            font-size: 10px;
            color: #666;
            margin: 2px 0 0 0;
        }
        .invoice-badge {
            background-color: var(--primary-dark);
            color: white;
            padding: 4px 8px;
            font-weight: bold;
            font-size: 11px;
            border-radius: 4px;
            text-align: center;
        }
        #footer {
            position: fixed;
            bottom: -30px;
            left: 0px;
            right: 0px;
            height: 25px;
            font-size: 8px;
            border-top: 1px solid var(--gray-medium);
            padding-top: 5px;
            text-align: center;
            color: #777;
        }
        .content {
            margin-top: 10px;
        }
        .info-container-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
        }
        .info-container-table td {
            border: none;
            padding: 0;
        }
        .info-box {
            background-color: var(--gray-light);
            padding: 10px 12px;
            border-radius: 5px;
            border-left: 4px solid var(--primary);
            border-top: 1px solid var(--gray-medium);
            border-right: 1px solid var(--gray-medium);
            border-bottom: 1px solid var(--gray-medium);
            min-height: 90px;
        }
        .info-box-title {
            font-size: 11px;
            font-weight: bold;
            color: var(--primary-dark);
            text-transform: uppercase;
            margin-bottom: 6px;
            border-bottom: 1px solid var(--gray-medium);
            padding-bottom: 3px;
        }
        .info-box-table {
            width: 100%;
            border-collapse: collapse;
        }
        .info-box-table td {
            padding: 2px 0;
            font-size: 9.5px;
            border: none;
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
        .section-title {
            font-size: 11px;
            font-weight: bold;
            color: var(--primary-dark);
            margin-bottom: 6px;
            text-transform: uppercase;
        }
        .items-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 9px;
            margin-bottom: 15px;
        }
        .items-table th {
            background-color: var(--primary-dark);
            color: white;
            padding: 6px 8px;
            font-weight: bold;
            text-align: left;
            border: 1px solid var(--primary-dark);
        }
        .items-table td {
            padding: 6px 8px;
            border-bottom: 1px solid var(--gray-medium);
            border-left: 1px solid var(--gray-medium);
            border-right: 1px solid var(--gray-medium);
        }
        .items-table tbody tr:nth-child(even) {
            background-color: var(--gray-light);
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
        .summary-container-table {
            width: 100%;
            border-collapse: collapse;
        }
        .summary-container-table td {
            border: none;
            padding: 0;
        }
        .observations-box {
            background-color: var(--gray-light);
            border: 1px solid var(--gray-medium);
            border-radius: 5px;
            padding: 10px;
            min-height: 80px;
        }
        .observations-title {
            font-weight: bold;
            font-size: 10px;
            color: var(--primary-dark);
            text-transform: uppercase;
            border-bottom: 1px solid var(--gray-medium);
            padding-bottom: 3px;
            margin-bottom: 5px;
        }
        .totals-table {
            width: 100%;
            border-collapse: collapse;
        }
        .totals-table td {
            padding: 5px 8px;
            border: none;
            font-size: 10px;
        }
        .totals-table tr.total-row {
            background-color: var(--primary-dark);
            color: white;
            font-weight: bold;
        }
        .totals-table tr.total-row td {
            font-size: 11px;
            border-top: 1px solid var(--primary-dark);
            border-bottom: 1px solid var(--primary-dark);
        }
    </style>
</head>
<body>
    <div id="header">
        <table class="header-table">
            <tr>
                <td class="header-cell" style="width: 12%; vertical-align: middle;">
                    <div style="font-weight: bold; font-size: 18px; color: var(--primary-dark);">UPTP</div>
                    <div style="font-size: 10px; color: #555;">Librería</div>
                </td>
                <td class="header-cell" style="width: 53%; padding-left: 10px;">
                    <div class="header-title">UPTP "J.J. MONTILLA"</div>
                    <div class="header-subtitle">Librería Universitaria & Facturación</div>
                </td>
                <td class="header-cell text-right" style="width: 35%; vertical-align: middle;">
                    <span class="invoice-badge">FACTURA DE VENTA</span>
                    <div style="font-size: 10px; color: #555; margin-top: 4px; font-weight: bold;">
                        Nº: {{ $factura->numero_factura }}
                    </div>
                </td>
            </tr>
        </table>
    </div>

    <div class="content">
        <table class="info-container-table">
            <tr>
                <!-- Client Info -->
                <td style="width: 49%; vertical-align: top;">
                    <div class="info-box">
                        <div class="info-box-title">Datos del Cliente</div>
                        <table class="info-box-table">
                            <tr>
                                <td style="color: #666; width: 30%;">Nombre:</td>
                                <td class="font-weight-bold">{{ $factura->cliente_nombre }} {{ $factura->cliente_apellido }}</td>
                            </tr>
                            <tr>
                                <td style="color: #666;">Cédula:</td>
                                <td class="font-weight-bold">{{ $factura->cedula }}</td>
                            </tr>
                        </table>
                    </div>
                </td>
                <!-- Spacing -->
                <td style="width: 2%;"></td>
                <!-- Invoice Info -->
                <td style="width: 49%; vertical-align: top;">
                    <div class="info-box" style="border-left-color: var(--primary-dark);">
                        <div class="info-box-title">Detalles del Documento</div>
                        <table class="info-box-table">
                            <tr>
                                <td style="color: #666; width: 40%;">Fecha Emisión:</td>
                                <td class="font-weight-bold">{{ \Carbon\Carbon::parse($factura->fecha)->format('d/m/Y') }}</td>
                            </tr>
                            <tr>
                                <td style="color: #666;">Condición:</td>
                                <td>
                                    <span class="badge {{ $factura->tipo === 'credito' ? 'badge-warning' : 'badge-success' }}">
                                        {{ strtoupper($factura->tipo) }}
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <td style="color: #666;">Estado:</td>
                                <td>
                                    @if ($factura->estado === 'pagada')
                                        <span class="badge badge-success">PAGADA</span>
                                    @elseif ($factura->estado === 'anulada')
                                        <span class="badge badge-danger">ANULADA</span>
                                    @else
                                        <span class="badge badge-warning">PENDIENTE</span>
                                    @endif
                                </td>
                            </tr>
                        </table>
                    </div>
                </td>
            </tr>
        </table>

        <div class="section-title">Detalle de Productos</div>
        <table class="items-table">
            <thead>
                <tr>
                    <th style="width: 15%;">Código</th>
                    <th>Producto</th>
                    <th style="width: 10%; text-align: center;">Cant.</th>
                    <th style="width: 15%; text-align: right;">Precio Unit.</th>
                    <th style="width: 15%; text-align: right;">Subtotal</th>
                    <th style="width: 12%; text-align: right;">IVA (16%)</th>
                    <th style="width: 15%; text-align: right;">Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($detalles as $detalle)
                    @php
                        $lineSubtotal = max(($detalle->cantidad * $detalle->precio_unitario) - $detalle->descuento, 0);
                        $lineIva = round($lineSubtotal * 0.16, 2);
                        $lineTotal = round($lineSubtotal + $lineIva, 2);
                    @endphp
                    <tr>
                        <td>{{ $detalle->codigo_barra }}</td>
                        <td class="font-weight-bold">{{ $detalle->producto_nombre }}</td>
                        <td class="text-center">{{ $detalle->cantidad }}</td>
                        <td class="text-right">${{ number_format($detalle->precio_unitario, 2) }}</td>
                        <td class="text-right">${{ number_format($lineSubtotal, 2) }}</td>
                        <td class="text-right">${{ number_format($lineIva, 2) }}</td>
                        <td class="text-right font-weight-bold">${{ number_format($lineTotal, 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <table class="summary-container-table">
            <tr>
                <!-- Observations and Payment details -->
                <td style="width: 55%; vertical-align: top;">
                    <div class="observations-box">
                        <div class="observations-title">Observaciones & Métodos de Pago</div>
                        <p style="margin: 0; color: #555; font-size: 9px; line-height: 1.5;">
                            Esta factura representa una transacción comercial bajo la condición de <strong>{{ $factura->tipo === 'credito' ? 'CRÉDITO' : 'CONTADO' }}</strong>.
                            @if (isset($factura->metodo_pago) && $factura->metodo_pago)
                                <br>Método de Pago registrado: <strong>{{ ucfirst($factura->metodo_pago) }}</strong>.
                            @endif
                        </p>
                        <div style="margin-top: 15px; font-style: italic; color: #888; font-size: 8px;">
                            Gracias por su compra. LIBRERÍA UPTP "J.J. MONTILLA"
                        </div>
                    </div>
                </td>
                <!-- Spacing -->
                <td style="width: 5%;"></td>
                <!-- Totals -->
                <td style="width: 40%; vertical-align: top;">
                    <table class="totals-table">
                        <tr>
                            <td style="color: #666;">Subtotal:</td>
                            <td class="text-right font-weight-bold">${{ number_format($factura->subtotal, 2) }}</td>
                        </tr>
                        @if ($factura->descuento > 0)
                        <tr>
                            <td style="color: #dc3545;">Descuento:</td>
                            <td class="text-right font-weight-bold" style="color: #dc3545;">-${{ number_format($factura->descuento, 2) }}</td>
                        </tr>
                        @endif
                        <tr>
                            <td style="color: #666;">IVA (16%):</td>
                            <td class="text-right font-weight-bold">${{ number_format($factura->impuesto, 2) }}</td>
                        </tr>
                        <tr class="total-row">
                            <td>Total General:</td>
                            <td class="text-right">${{ number_format($factura->total, 2) }}</td>
                        </tr>
                    </table>
                </td>
            </tr>
        </table>
    </div>

    <div id="footer">
        UPTP "J.J. MONTILLA" • Documento generado el {{ now()->format('d/m/Y H:i') }} • Factura #{{ $factura->numero_factura }}
    </div>

    <script type="text/php">
        if (isset($pdf)) {
            $pdf->page_text(520, 800, "Página {PAGE_NUM} de {PAGE_COUNT}", $fontMetrics->get_font("DejaVu Sans, Arial, sans-serif"), 8);
        }
    </script>
</body>
</html>
