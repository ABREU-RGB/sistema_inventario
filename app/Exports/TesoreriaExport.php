<?php

namespace App\Exports;

use App\Models\Tesoreria;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class TesoreriaExport implements FromView, ShouldAutoSize
{
    protected $fecha_inicio;
    protected $fecha_fin;

    public function __construct($fecha_inicio = null, $fecha_fin = null)
    {
        $this->fecha_inicio = $fecha_inicio;
        $this->fecha_fin = $fecha_fin;
    }

    public function view(): View
    {
        // Obtener movimientos usando el método reporte (Query Builder)
        $movimientos = Tesoreria::reporte($this->fecha_inicio, $this->fecha_fin);

        return view('tesoreria.reporteEXCEL', [
            'movimientos' => $movimientos,
            'fecha_inicio' => $this->fecha_inicio,
            'fecha_fin' => $this->fecha_fin
        ]);
    }
}
