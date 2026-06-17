<table>
    <tr>
        <td colspan="8" style="text-align: center; vertical-align: middle; font-size: 14px;">
            <img src="{{ public_path('images/logotipo_uptp.png') }}" alt="Logo" width="80">
            <strong><h1>UPTP "J.J. MONTILLA"</h1></strong>
            <h3>Reporte de Préstamos</h3>
        </td>
    </tr>
    <tr>
        <td colspan="8"></td> <!-- fila vacía para separar -->
    </tr>
    <tr >
        <th style="background: #D7263D; color: white;">ID</th>
        <th style="background: #D7263D; color: white;">Nombre Usuario</th>
        <th style="background: #D7263D; color: white;">Cantidad de libros</th>
        <th style="background: #D7263D; color: white;">Fecha inicio</th>
        <th style="background: #D7263D; color: white;">Fecha fin</th>
        <th style="background: #D7263D; color: white;">Descripcion</th>
        <th style="background: #D7263D; color: white;">Estatus</th>
        <th style="background: #D7263D; color: white;">Creado</th>
    </tr>
    @foreach($prestamos as $prestamo)
    <tr>
        <td>{{ $prestamo['id'] }}</td>
        <td>{{ $prestamo['nombre'] }}</td>
        <td>{{ $prestamo['cantidad_de_libros'] }}</td>
        <td>{{ $prestamo['fecha_de_inicio'] }}</td>
        <td>{{ $prestamo['fecha_de_fin'] }}</td>
        <td>{{ $prestamo['descripcion'] }}</td>
        <td>{{ $prestamo['estado'] }}</td>
        <td>{{ $prestamo['creado'] }}</td>
    </tr>
    @endforeach
</table>