<?php

namespace App\Exports;

use App\Models\Prestamo;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class PrestamosExport implements FromView, ShouldAutoSize
{
    // Propiedades protegidas para almacenar las fechas de filtrado
    protected $fecha_inicio;
    protected $fecha_fin;

    /**
     * Constructor de la clase
     * Se ejecuta al crear una nueva instancia del exportador
     * 
     * @param mixed $fecha_inicio Fecha inicial para filtrar los préstamos (opcional)
     * @param mixed $fecha_fin Fecha final para filtrar los préstamos (opcional)
     */
    public function __construct($fecha_inicio = null, $fecha_fin = null)
    {
        // Asigna las fechas recibidas a las propiedades de la clase
        $this->fecha_inicio = $fecha_inicio;
        $this->fecha_fin = $fecha_fin;
    }

    /**
     * Método principal que genera la vista para el reporte Excel
     * Implementa el contrato FromView de Maatwebsite/Excel
     * 
     * @return View La vista Blade que se convertirá en archivo Excel
     */
    public function view(): View
    {
        // Obtiene los datos de préstamos usando el método reporte del modelo Prestamo
        // Pasa las fechas de filtrado si están disponibles
        $resultado = Prestamo::reporte($this->fecha_inicio, $this->fecha_fin);

        // Transforma la colección de resultados para formatear los datos
        $prestamos = collect($resultado)->map(function ($item) {
            // Determina el texto del estatus basado en el valor numérico
            // 1 = Activo, cualquier otro valor = Inactivo
            $estatus = isset($item->estatus) && intval($item->estatus) === 1 ? 'Activo' : 'Inactivo';

            // Retorna un array asociativo con los datos formateados
            return [
                'id' => $item->id,  // ID del préstamo
                'nombre' => $item->name ?? ($item->usuario_id ?? ''),  // Nombre del usuario o ID si no hay nombre
                'cantidad_de_libros' => $item->cantidad ?? 0,  // Cantidad de libros prestados
                'fecha_de_inicio' => $item->fecha_inicio ?? '',  // Fecha de inicio del préstamo
                'fecha_de_fin' => $item->fecha_fin ?? '',  // Fecha de fin del préstamo
                'descripcion' => $item->descripcion ?? '',  // Descripción adicional
                'estado' => $estatus,  // Estado formateado (Activo/Inactivo)
                'creado' => $item->created_at ?? '',  // Fecha de creación del registro
            ];
        });

        // Retorna la vista Blade que será convertida a Excel
        // Pasa la colección de préstamos formateada a la vista
        return view('prestamo.reporteEXCEL', [
            'prestamos' => $prestamos
        ]);
    }
}