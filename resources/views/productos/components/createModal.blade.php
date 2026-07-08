<div class="modal fade" id="createModal" tabindex="-1" role="dialog" aria-labelledby="createModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="createModalLabel"><i class="fas fa-box mr-2"></i>Registrar Nuevo Producto</h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="createForm" action="{{ route('productos.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label for="modal_codigo_barra">Código de Barra <span class="text-secondary">(Opcional)</span></label>
                            <div class="input-group">
                                <input type="text" name="codigo_barra" id="modal_codigo_barra" class="form-control" placeholder="Autogenerado si se deja vacío">
                                <div class="input-group-append">
                                    <button class="btn btn-outline-secondary" type="button" id="btn-modal-generar-barcode" title="Generar Código de Barra">
                                        <i class="fas fa-random"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 form-group">
                            <label for="modal_nombre">Nombre <span class="text-danger">*</span></label>
                            <input type="text" name="nombre" id="modal_nombre" class="form-control" placeholder="Ej. Camiseta Deportiva" required>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label for="modal_marca">Marca <span class="text-danger">*</span></label>
                            <input type="text" name="marca" id="modal_marca" class="form-control" placeholder="Ej. Nike" required>
                        </div>
                        <div class="col-md-6 form-group">
                            <label for="modal_categoria">Categoría <span class="text-danger">*</span></label>
                            <input type="text" name="categoria" id="modal_categoria" class="form-control" placeholder="Ej. Ropa Deportiva" required>
                        </div>
                    </div>
                    <div class="row align-items-center mb-2">
                        <div class="col-md-6 form-group">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="modal_tiene_medidas" name="tiene_medidas" value="1">
                                <label class="form-check-label" for="modal_tiene_medidas">Este producto tiene talla o peso</label>
                            </div>
                        </div>
                        <div class="col-md-6 text-right text-muted small">
                            Si el producto no usa talla o peso, no es necesario marcar ni completar este campo.
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-4 form-group d-none" id="modal_div_talla">
                            <label for="modal_talla">Talla</label>
                            <input type="text" name="talla" id="modal_talla" class="form-control" placeholder="Ej. M, 40, L">
                        </div>
                        <div class="col-md-4 form-group d-none" id="modal_div_peso">
                            <label for="modal_peso">Peso</label>
                            <input type="text" name="peso" id="modal_peso" class="form-control" placeholder="Ej. 500g, 0.5kg">
                        </div>
                        <div class="col-md-4 form-group">
                            <label for="modal_precio">Precio <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text">$</span>
                                </div>
                                <input type="number" step="0.01" name="precio" id="modal_precio" class="form-control" placeholder="0.00" required>
                            </div>
                        </div>
                    </div>
                    <hr>
                    <h5 class="text-secondary"><i class="fas fa-warehouse mr-2"></i>Inicialización del Inventario</h5>
                    <div class="row">
                        <div class="col-md-3 form-group">
                            <label for="modal_stock_inicial">Stock Inicial</label>
                            <input type="number" name="stock_inicial" id="modal_stock_inicial" class="form-control" value="1" min="0">
                        </div>
                        <div class="col-md-3 form-group">
                            <label for="modal_stock_minimo">Stock Mínimo</label>
                            <input type="number" name="stock_minimo" id="modal_stock_minimo" class="form-control" value="5">
                        </div>
                        <div class="col-md-3 form-group">
                            <label for="modal_ubicacion">Ubicación Almacén</label>
                            <input type="text" name="ubicacion" id="modal_ubicacion" class="form-control" value="Almacén Principal">
                        </div>
                        <div class="col-md-4 form-group">
                            <label for="modal_estatus">Estatus <span class="text-danger">*</span></label>
                            <select name="estatus" id="modal_estatus" class="form-control" required>
                                <option value="1" selected>Disponible</option>
                                <option value="0">Descontinuado</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary"><i class="fas fa-save mr-1"></i> Guardar Producto</button>
                </div>
            </form>
        </div>
    </div>
</div>
