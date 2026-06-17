<?php

namespace App\Exports;

use App\Models\Producto;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class ProductosExport implements FromView, ShouldAutoSize
{
    protected $buscar;

    public function __construct($buscar = null)
    {
        $this->buscar = $buscar;
    }

    public function view(): View
    {
        // Obtener productos usando el método reporte (Query Builder)
        $productos = Producto::reporte($this->buscar);

        return view('productos.reporteEXCEL', [
            'productos' => $productos
        ]);
    }
}
