<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reporte de Préstamos</title>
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
    </style>
</head>
<body>
    <div id="header">
        <table class="header-table">
            <tr>
                <td class="header-cell" style="width: 15%; vertical-align: middle;">
                    <div style="font-weight: bold; font-size: 18px; color: var(--primary-dark);">UPTP</div>
                    <div style="font-size: 10px; color: #555;">Préstamos</div>
                </td>
                <td class="header-cell" style="width: 85%; padding-left: 10px;">
                    <div class="header-title">UPTP "J.J. MONTILLA"</div>
                    <div class="header-subtitle">Reporte Oficial del Registro de Préstamos</div>
                </td>
            </tr>
        </table>
    </div>

    <div class="content">
        <div class="filtros-info">
            <h2>Reporte de Préstamos</h2>
            <div>Periodo: <strong>
                @if ($fecha_inicio && $fecha_fin)
                    {{ \Carbon\Carbon::parse($fecha_inicio)->format('d/m/Y') }} hasta {{ \Carbon\Carbon::parse($fecha_fin)->format('d/m/Y') }}
                @else
                    Todas las fechas
                @endif
            </strong></div>
        </div>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th style="width: 8%;">ID</th>
                        <th style="width: 25%;">Usuario</th>
                        <th style="width: 10%;" class="text-center">Libros</th>
                        <th style="width: 13%;" class="text-center">Fecha Inicio</th>
                        <th style="width: 13%;" class="text-center">Fecha Fin</th>
                        <th style="width: 10%;" class="text-center">Estado</th>
                        <th style="width: 21%;" class="text-center">Fecha Registro</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($data as $prestamo)
                        <tr>
                            <td class="text-center">{{ $prestamo->id }}</td>
                            <td>{{ Str::limit($prestamo->name, 30) }}</td>
                            <td class="text-center">{{ $prestamo->cantidad }}</td>
                            <td class="text-center">{{ \Carbon\Carbon::parse($prestamo->fecha_inicio)->format('d/m/Y') }}</td>
                            <td class="text-center">{{ \Carbon\Carbon::parse($prestamo->fecha_fin)->format('d/m/Y') }}</td>
                            <td class="text-center">
                                @if ($prestamo->estatus == 1)
                                    <span class="badge badge-success">Activo</span>
                                @else
                                    <span class="badge badge-danger">Inactivo</span>
                                @endif
                            </td>
                            <td class="text-center">{{ \Carbon\Carbon::parse($prestamo->created_at)->format('d/m/Y H:i') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center" style="padding: 20px;">No se encontraron préstamos registrados.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if (!$data->isEmpty())
            <div class="resumen" style="margin-top: 15px; background-color: #f1f3f5; padding: 10px; border-radius: 5px; border: 1px solid #dee2e6;">
                <table style="width: 100%; font-size: 10px;">
                    <tr>
                        <td><strong>Total de préstamos:</strong> <span class="font-weight-bold">{{ $data->count() }}</span></td>
                        <td><strong>Activos:</strong> <span class="font-weight-bold">{{ $data->where('estatus', 1)->count() }}</span></td>
                        <td class="text-right"><strong>Libros prestados:</strong> <span class="font-weight-bold">{{ $data->sum('cantidad') }}</span></td>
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
