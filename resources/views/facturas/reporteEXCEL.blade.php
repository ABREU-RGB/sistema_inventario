<table>
    <thead>
        <tr>
            <th colspan="8" style="font-size: 14px; font-weight: bold; text-align: center;">UPTP "J.J. MONTILLA"</th>
        </tr>
        <tr>
            <th colspan="8" style="font-size: 12px; font-weight: bold; text-align: center;">Registro de Facturas de Venta</th>
        </tr>
        <tr>
            <th colspan="8" style="font-size: 10px; text-align: center; color: #555555;">
                Periodo: 
                @if ($fecha_inicio && $fecha_fin)
                    {{ \Carbon\Carbon::parse($fecha_inicio)->format('d/m/Y') }} hasta {{ \Carbon\Carbon::parse($fecha_fin)->format('d/m/Y') }}
                @else
                    Todas las facturas
                @endif
            </th>
        </tr>
        <tr></tr>
        <tr style="background-color: #007bff; color: #ffffff; font-weight: bold;">
            <th>Factura Nº</th>
            <th>Cliente</th>
            <th>Cédula</th>
            <th>Condición</th>
            <th>Fecha</th>
            <th>Subtotal</th>
            <th>IVA (16%)</th>
            <th>Total General</th>
            <th>Estado</th>
        </tr>
    </thead>
    <tbody>
        @php
            $subtotalAcum = 0;
            $ivaAcum = 0;
            $totalAcum = 0;
        @endphp
        @foreach($facturas as $fact)
            @php
                if ($fact->estado !== 'anulada') {
                    $subtotalAcum += $fact->subtotal;
                    $ivaAcum += $fact->impuesto;
                    $totalAcum += $fact->total;
                }
            @endphp
            <tr>
                <td>{{ $fact->numero_factura }}</td>
                <td>{{ $fact->cliente_nombre }} {{ $fact->cliente_apellido }}</td>
                <td>{{ $fact->cedula }}</td>
                <td>{{ strtoupper($fact->tipo) }}</td>
                <td>{{ \Carbon\Carbon::parse($fact->fecha)->format('d/m/Y') }}</td>
                <td style="text-align: right;">{{ number_format($fact->subtotal, 2) }}</td>
                <td style="text-align: right;">{{ number_format($fact->impuesto, 2) }}</td>
                <td style="text-align: right; font-weight: bold; color: #28a745;">{{ number_format($fact->total, 2) }}</td>
                <td style="text-align: center;">{{ ucfirst($fact->estado) }}</td>
            </tr>
        @endforeach
        <tr></tr>
        <tr>
            <td colspan="5" style="text-align: right; font-weight: bold;">Subtotal Acumulado:</td>
            <td style="text-align: right; font-weight: bold;">{{ number_format($subtotalAcum, 2) }}</td>
        </tr>
        <tr>
            <td colspan="5" style="text-align: right; font-weight: bold;">IVA (16%):</td>
            <td style="text-align: right; font-weight: bold;">{{ number_format($ivaAcum, 2) }}</td>
        </tr>
        <tr>
            <td colspan="5" style="text-align: right; font-weight: bold;">Total Acumulado:</td>
            <td style="text-align: right; font-weight: bold; color: #28a745;">{{ number_format($totalAcum, 2) }}</td>
        </tr>
    </tbody>
</table>
