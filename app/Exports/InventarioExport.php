<?php

namespace App\Exports;

use App\Models\Inventario;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class InventarioExport implements FromView, ShouldAutoSize
{
    protected $buscar;

    public function __construct($buscar = null)
    {
        $this->buscar = $buscar;
    }

    public function view(): View
    {
        // Obtener inventarios usando el método reporte (Query Builder)
        $inventarios = Inventario::reporte($this->buscar);

        return view('inventario.reporteEXCEL', [
            'inventarios' => $inventarios
        ]);
    }
}
