@extends('adminlte::page')

@section('title', 'Ver Factura')

@section('content_header')
    <h1>Factura: {{ $factura->numero_factura ?? 'N/A' }}</h1>
@stop

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <div>
            <strong>Cliente:</strong> {{ $factura->cliente_nombre }} {{ $factura->cliente_apellido }} &nbsp; <small class="text-muted">({{ $factura->cedula }})</small>
            <br>
            <strong>Fecha:</strong> {{ $factura->fecha }} &nbsp; <strong>Estado:</strong> {{ $factura->estado }}
        </div>
        <div class="btn-group" role="group">
            <a href="{{ route('facturas.reporteFacturaPDF', $factura->id) }}" target="_blank" class="btn btn-danger"><i class="fas fa-file-pdf mr-1"></i> PDF</a>
            <a href="{{ route('facturas.edit', $factura->id) }}" class="btn btn-warning"><i class="fas fa-edit mr-1"></i> Editar</a>
            <form action="{{ route('facturas.destroy', $factura->id) }}" method="POST" onsubmit="return confirm('¿Confirma anular/eliminar esta factura?');" style="display:inline-block;">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger"><i class="fas fa-trash-alt mr-1"></i> Anular</button>
            </form>
        </div>
    </div>
    <div class="card-body">
        <div class="row mb-3">
            <div class="col-md-6">
                <h5>Datos del Cliente</h5>
                <p>
                    <strong>Nombre:</strong> {{ $factura->cliente_nombre }} {{ $factura->cliente_apellido }}<br>
                    <strong>Cédula:</strong> {{ $factura->cedula }}<br>
                    <strong>Teléfono:</strong> {{ $factura->telefono ?? '—' }}<br>
                    <strong>Email:</strong> {{ $factura->email ?? '—' }}<br>
                    <strong>Método de Pago:</strong> {{ ucfirst($factura->metodo_pago ?? '—') }}
                </p>
            </div>
            <div class="col-md-6 text-right">
                <h5>Resumen</h5>
                <p>
                    <strong>Subtotal:</strong> ${{ number_format($factura->subtotal ?? 0, 2) }}<br>
                    <strong>Impuesto:</strong> ${{ number_format($factura->impuesto ?? 0, 2) }}<br>
                    <strong>Descuento:</strong> ${{ number_format($factura->descuento ?? 0, 2) }}<br>
                    <strong>Total:</strong> <span class="h4 text-success">${{ number_format($factura->total ?? 0, 2) }}</span>
                </p>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered table-striped">
                <thead class="bg-primary text-white">
                    <tr>
                        <th>#</th>
                        <th>Producto</th>
                        <th>Código</th>
                        <th style="text-align:right;">Cantidad</th>
                        <th style="text-align:right;">Precio Unit.</th>
                        <th style="text-align:right;">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($detalles as $i => $det)
                        <tr>
                            <td>{{ $i + 1 }}</td>
                            <td>{{ $det->producto_nombre }}</td>
                            <td>{{ $det->codigo_barra }}</td>
                            <td style="text-align:right;">{{ $det->cantidad }}</td>
                            <td style="text-align:right;">${{ number_format($det->precio_unitario ?? $det->producto_precio ?? 0, 2) }}</td>
                            <td style="text-align:right;">${{ number_format($det->subtotal ?? 0, 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@stop
