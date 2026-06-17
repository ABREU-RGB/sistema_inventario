<div class="row">
    <div class="col-md-12 m-auto">
        <div class="card card-warning shadow-lg">
            <div class="card-header bg-warning">
                <h3 class="card-title text-white"><i class="fas fa-edit mr-2"></i><b>Editar Producto: {{ $producto->nombre }}</b></h3>
                <div class="card-tools">
                    <a href="javascript:void(0)" class="btn btn-tool text-white" onclick="GoTo('{{ route('productos.index') }}')">
                        <i class="fas fa-arrow-left mr-1"></i>
                        <b>Volver</b>
                    </a>
                </div>
            </div>
            <div class="card-body">
                <form id="editForm" action="{{ route('productos.update', $id) }}" method="POST">
                    @csrf
                    @method('POST')
                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label for="codigo_barra">Código de Barra <span class="text-secondary">(Opcional)</span></label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="fas fa-barcode"></i></span>
                                </div>
                                <input type="text" class="form-control" id="codigo_barra" name="codigo_barra" value="{{ $producto->codigo_barra }}" placeholder="Autogenerado si se deja vacío">
                                <div class="input-group-append">
                                    <button class="btn btn-outline-secondary" type="button" id="btn-edit-generar-barcode" title="Generar Código de Barra">
                                        <i class="fas fa-random"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 form-group">
                            <label for="nombre">Nombre del Producto <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="fas fa-tag"></i></span>
                                </div>
                                <input type="text" class="form-control" id="nombre" name="nombre" value="{{ $producto->nombre }}" required>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label for="marca">Marca <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="fas fa-copyright"></i></span>
                                </div>
                                <input type="text" class="form-control" id="marca" name="marca" value="{{ $producto->marca }}" required>
                            </div>
                        </div>
                        <div class="col-md-6 form-group">
                            <label for="categoria">Categoría <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="fas fa-folder"></i></span>
                                </div>
                                <input type="text" class="form-control" id="categoria" name="categoria" value="{{ $producto->categoria }}" required>
                            </div>
                        </div>
                    </div>

                    <div class="row align-items-center mb-2">
                        <div class="col-md-6 form-group">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="tiene_talla" name="tiene_talla" value="1" {{ !empty($producto->talla) ? 'checked' : '' }}>
                                <label class="form-check-label" for="tiene_talla">Este producto tiene talla</label>
                            </div>
                        </div>
                        <div class="col-md-6 text-right text-muted small">
                            Si el producto no usa talla, no es necesario marcar ni completar este campo.
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-4 form-group {{ empty($producto->talla) ? 'd-none' : '' }}" id="div_talla">
                            <label for="talla">Talla</label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="fas fa-ruler-combined"></i></span>
                                </div>
                                <input type="text" class="form-control" id="talla" name="talla" value="{{ $producto->talla }}" placeholder="Ej. M, 40, L">
                            </div>
                        </div>
                        <div class="col-md-4 form-group">
                            <label for="color">Color</label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="fas fa-palette"></i></span>
                                </div>
                                <input type="text" class="form-control" id="color" name="color" value="{{ $producto->color }}" placeholder="Ej. Rojo (Opcional)">
                            </div>
                        </div>
                        <div class="col-md-4 form-group">
                            <label for="precio">Precio Unitario <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text">$</span>
                                </div>
                                <input type="number" step="0.01" class="form-control" id="precio" name="precio" value="{{ $producto->precio }}" required>
                            </div>
                        </div>
                    </div>

                    <hr>
                    <h5 class="text-secondary"><i class="fas fa-warehouse mr-2"></i>Actualización del Inventario</h5>
                    <div class="row">
                        <div class="col-md-4 form-group">
                            <label for="stock_actual">Stock Actual</label>
                            <input type="number" class="form-control" id="stock_actual" name="stock_actual" value="{{ $producto->stock_actual ?? 0 }}" min="0">
                        </div>
                        <div class="col-md-4 form-group">
                            <label for="stock_minimo">Stock Mínimo</label>
                            <input type="number" class="form-control" id="stock_minimo" name="stock_minimo" value="{{ $producto->stock_minimo ?? 5 }}" min="0">
                        </div>
                        <div class="col-md-4 form-group">
                            <label for="ubicacion">Ubicación Almacén</label>
                            <input type="text" class="form-control" id="ubicacion" name="ubicacion" value="{{ $producto->ubicacion ?? 'Almacén Principal' }}">
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label for="estatus">Estatus <span class="text-danger">*</span></label>
                            <select name="estatus" id="estatus" class="form-control" required>
                                <option value="1" {{ $producto->estatus == 1 ? 'selected' : '' }}>Disponible</option>
                                <option value="0" {{ $producto->estatus == 0 ? 'selected' : '' }}>Descontinuado</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-group text-right mt-3">
                        <a href="javascript:void(0)" onclick="GoTo('{{ route('productos.index') }}')" class="btn btn-danger mr-2">Cancelar</a>
                        <button type="submit" class="btn btn-warning text-white"><i class="fas fa-save mr-1"></i> Guardar Cambios</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
