<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reporte de Tesorería</title>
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
            font-size: 9.5px;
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
            padding: 7px 6px;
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
        .text-success {
            color: #28a745;
        }
        .text-danger {
            color: #dc3545;
        }
        .resumen {
            margin-top: 15px;
            background-color: #f1f3f5;
            padding: 10px;
            border-radius: 5px;
            border: 1px solid #dee2e6;
        }
    </style>
</head>
<body>
    <div id="header">
        <table class="header-table">
            <tr>
                <td class="header-cell" style="width: 15%; vertical-align: middle;">
                    <div style="font-weight: bold; font-size: 18px; color: var(--primary-dark);">UPTP</div>
                    <div style="font-size: 10px; color: #555;">Tesorería</div>
                </td>
                <td class="header-cell" style="width: 85%; padding-left: 10px;">
                    <div class="header-title">UPTP "J.J. MONTILLA"</div>
                    <div class="header-subtitle">Libro Mayor - Control de Tesorería</div>
                </td>
            </tr>
        </table>
    </div>

    <div class="content">
        <div class="filtros-info">
            <h2>Movimientos Financieros Registrados</h2>
            <div>Periodo: 
                <strong>
                    @if ($fecha_inicio && $fecha_fin)
                        {{ \Carbon\Carbon::parse($fecha_inicio)->format('d/m/Y') }} hasta {{ \Carbon\Carbon::parse($fecha_fin)->format('d/m/Y') }}
                    @else
                        Todos los movimientos registrados
                    @endif
                </strong>
            </div>
        </div>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th style="width: 12%;">Fecha</th>
                        <th style="width: 25%;">Concepto</th>
                        <th style="width: 12%; text-align: center;">Tipo</th>
                        <th style="width: 15%;">Método de Pago</th>
                        <th style="width: 12%; text-align: right;">Saldo Ant.</th>
                        <th style="width: 12%; text-align: right;">Movimiento</th>
                        <th style="width: 12%; text-align: right;">Saldo Final</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                        $totalIngresos = 0;
                        $totalEgresos = 0;
                    @endphp
                    @forelse ($data as $mov)
                        @php
                            if ($mov->tipo_movimiento === 'ingreso') {
                                $totalIngresos += $mov->movimiento;
                            } else {
                                $totalEgresos += $mov->movimiento;
                            }
                        @endphp
                        <tr>
                            <td>{{ \Carbon\Carbon::parse($mov->fecha)->format('d/m/Y') }}</td>
                            <td>
                                <strong>{{ $mov->concepto }}</strong>
                                @if ($mov->factura_id)
                                    <br><small style="color: #666;">Factura: {{ $mov->numero_factura }}</small>
                                @endif
                            </td>
                            <td class="text-center">
                                @if ($mov->tipo_movimiento === 'ingreso')
                                    <span class="badge badge-success">Ingreso</span>
                                @else
                                    <span class="badge badge-danger">Egreso</span>
                                @endif
                            </td>
                            <td>{{ ucfirst($mov->metodo_pago) }}</td>
                            <td class="text-right">${{ number_format($mov->saldo_anterior, 2) }}</td>
                            <td class="text-right font-weight-bold {{ $mov->tipo_movimiento === 'ingreso' ? 'text-success' : 'text-danger' }}">
                                {{ $mov->tipo_movimiento === 'ingreso' ? '+' : '-' }}${{ number_format($mov->movimiento, 2) }}
                            </td>
                            <td class="text-right font-weight-bold">${{ number_format($mov->saldo_final, 2) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center" style="padding: 20px;">No se encontraron movimientos financieros.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if (!$data->isEmpty())
            <div class="resumen">
                <table style="width: 100%; font-size: 10.5px;">
                    <tr>
                        <td><strong>Total Ingresos:</strong> <span class="text-success font-weight-bold">+${{ number_format($totalIngresos, 2) }}</span></td>
                        <td><strong>Total Egresos (Gastos):</strong> <span class="text-danger font-weight-bold">-${{ number_format($totalEgresos, 2) }}</span></td>
                        <td class="text-right">
                            <strong>Balance Neto del Periodo:</strong> 
                            <span class="font-weight-bold {{ ($totalIngresos - $totalEgresos) >= 0 ? 'text-success' : 'text-danger' }}">
                                ${{ number_format($totalIngresos - $totalEgresos, 2) }}
                            </span>
                        </td>
                    </tr>
                </table>
            </div>
        @endif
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
