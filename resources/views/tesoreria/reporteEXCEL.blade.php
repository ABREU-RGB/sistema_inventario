<table>
    <thead>
        <tr>
            <th colspan="7" style="font-size: 14px; font-weight: bold; text-align: center;">UPTP "J.J. MONTILLA"</th>
        </tr>
        <tr>
            <th colspan="7" style="font-size: 12px; font-weight: bold; text-align: center;">Libro Mayor - Reporte de Tesorería</th>
        </tr>
        <tr>
            <th colspan="7" style="font-size: 10px; text-align: center; color: #555555;">
                Periodo: 
                @if ($fecha_inicio && $fecha_fin)
                    {{ \Carbon\Carbon::parse($fecha_inicio)->format('d/m/Y') }} hasta {{ \Carbon\Carbon::parse($fecha_fin)->format('d/m/Y') }}
                @else
                    Todos los movimientos
                @endif
            </th>
        </tr>
        <tr></tr>
        <tr style="background-color: #007bff; color: #ffffff; font-weight: bold;">
            <th>Fecha</th>
            <th>Concepto</th>
            <th>Tipo</th>
            <th>Método de Pago</th>
            <th>Saldo Anterior</th>
            <th>Movimiento</th>
            <th>Saldo Final</th>
        </tr>
    </thead>
    <tbody>
        @php
            $totalIngresos = 0;
            $totalEgresos = 0;
        @endphp
        @foreach($movimientos as $mov)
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
                    {{ $mov->concepto }}
                    @if ($mov->factura_id)
                        (Factura: {{ $mov->numero_factura }})
                    @endif
                </td>
                <td style="text-align: center;">{{ ucfirst($mov->tipo_movimiento) }}</td>
                <td>{{ ucfirst($mov->metodo_pago) }}</td>
                <td style="text-align: right;">{{ number_format($mov->saldo_anterior, 2) }}</td>
                <td style="text-align: right; font-weight: bold; color: {{ $mov->tipo_movimiento === 'ingreso' ? '#28a745' : '#dc3545' }}">
                    {{ $mov->tipo_movimiento === 'ingreso' ? '+' : '-' }}{{ number_format($mov->movimiento, 2) }}
                </td>
                <td style="text-align: right; font-weight: bold;">{{ number_format($mov->saldo_final, 2) }}</td>
            </tr>
        @endforeach
        <tr></tr>
        <tr>
            <td colspan="4" style="text-align: right; font-weight: bold;">Total Ingresos:</td>
            <td style="text-align: right; font-weight: bold; color: #28a745;">+{{ number_format($totalIngresos, 2) }}</td>
        </tr>
        <tr>
            <td colspan="4" style="text-align: right; font-weight: bold;">Total Egresos (Gastos):</td>
            <td style="text-align: right; font-weight: bold; color: #dc3545;">-{{ number_format($totalEgresos, 2) }}</td>
        </tr>
        <tr>
            <td colspan="4" style="text-align: right; font-weight: bold;">Balance Neto:</td>
            <td style="text-align: right; font-weight: bold; color: {{ ($totalIngresos - $totalEgresos) >= 0 ? '#28a745' : '#dc3545' }}">{{ number_format($totalIngresos - $totalEgresos, 2) }}</td>
        </tr>
    </tbody>
</table>
