@extends('adminlte::page')

@section('content_header')
    <h1>Edita un libro</h1>
    <p>Bienvenido {{ auth()->user()->name }}.</p>
@stop

@section('content')
    <div class="row">
        <div class="col-md-12 m-auto">
            <div class="card card-primary">
                @if (isset($id))
                    <div class="card-header">
                        <h3 class="card-title"><b>Editar los campos del formulario</b></h3>

                        <div class="card-tools">
                            <a href="{{ url('libros') }}" class="btn btn-tool">
                                <i class="fas fa-arrow-left"></i>
                                <b>Volver</b>
                            </a>
                        </div>
                    </div>
                    <div class="card-body" style="display: block;">
                        <form action="{{ route('libros.update', $id) }}" method="POST">
                            @csrf
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="titulo">Título</label>
                                        <div class="input-group mb-3">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text inline-block"><i
                                                        class="fas fa-tag"></i></span>
                                            </div>
                                            <input type="text" class="form-control" id="titulo" name="titulo"
                                                placeholder="Ingrese el título del libro" value="{{ $libro->titulo }}">
                                        </div>
                                        @error('titulo')
                                            <div class="alert text-danger p-0 m-0">
                                                <b>{{ 'Este campo es obligatorio.' }}</b>
                                            </div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="autor">Autor</label>
                                        <div class="input-group mb-3">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text inline-block"><i
                                                        class="fas fa-pen"></i></span>
                                            </div>
                                            <input type="text" class="form-control" id="autor" name="autor"
                                                placeholder="Ingrese el autor del libro" value="{{ $libro->autor }}">
                                        </div>
                                        @error('autor')
                                            <div class="alert text-danger p-0 m-0">
                                                <b>{{ 'Este campo es obligatorio.' }}</b>
                                            </div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="año_publicacion">Año de publicación</label>
                                        <div class="input-group mb-3">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text inline-block"><i
                                                        class="fas fa-calendar"></i></span>
                                            </div>
                                            <input type="date" class="form-control" id="año_publicacion"
                                                name="año_publicacion" placeholder="Ingrese el año de publicación del libro"
                                                value="{{ $libro->año_publicacion }}">
                                        </div>
                                        @error('año_publicacion')
                                            <div class="alert text-danger p-0 m-0">
                                                <b>{{ 'Este campo es obligatorio.' }}</b>
                                            </div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="genero">Genero</label>
                                        <div class="input-group mb-3">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text inline-block"><i
                                                        class="fas fa-book"></i></span>
                                            </div>
                                            <input type="text" class="form-control" id="genero" name="genero"
                                                placeholder="Ingrese el genero del libro" value="{{ $libro->genero }}">
                                        </div>
                                        @error('genero')
                                            <div class="alert text-danger p-0 m-0">
                                                <b>{{ 'Este campo es obligatorio.' }}</b>
                                            </div>
                                        @enderror
                                    </div>
                                </div>



                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="idioma">Idioma</label>
                                        <div class="input-group mb-3">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text inline-block"><i
                                                        class="fas fa-language"></i></span>
                                            </div>
                                            <select name="idioma" id="idioma" class="form-control">
                                                <option value="" disabled selected>Seleccione un idioma</option>
                                                <option value="Español"
                                                    {{ old('idioma', $libro->idioma) == 'Español' ? 'selected' : '' }}>
                                                    Español</option>
                                                <option value="Inglés"
                                                    {{ old('idioma', $libro->idioma) == 'Inglés' ? 'selected' : '' }}>
                                                    Inglés</option>
                                                <option value="Francés"
                                                    {{ old('idioma', $libro->idioma) == 'Francés' ? 'selected' : '' }}>
                                                    Francés</option>
                                                <option value="Alemán"
                                                    {{ old('idioma', $libro->idioma) == 'Alemán' ? 'selected' : '' }}>
                                                    Alemán</option>
                                                <option value="Italiano"
                                                    {{ old('idioma', $libro->idioma) == 'Italiano' ? 'selected' : '' }}>
                                                    Italiano</option>
                                                <option value="Portugués"
                                                    {{ old('idioma', $libro->idioma) == 'Portugués' ? 'selected' : '' }}>
                                                    Portugués</option>
                                                <option value="Chino"
                                                    {{ old('idioma', $libro->idioma) == 'Chino' ? 'selected' : '' }}>Chino
                                                </option>
                                                <option value="Japonés"
                                                    {{ old('idioma', $libro->idioma) == 'Japonés' ? 'selected' : '' }}>
                                                    Japonés</option>
                                                <option value="Ruso"
                                                    {{ old('idioma', $libro->idioma) == 'Ruso' ? 'selected' : '' }}>Ruso
                                                </option>
                                                <option value="Árabe"
                                                    {{ old('idioma', $libro->idioma) == 'Árabe' ? 'selected' : '' }}>Árabe
                                                </option>
                                            </select>
                                        </div>
                                        @error('idioma')
                                            <div class="alert text-danger p-0 m-0">
                                                <b>{{ 'Este campo es obligatorio.' }}</b>
                                            </div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="cantidad_stock">Cantidad en Stock</label>
                                        <div class="input-group mb-3">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text inline-block"><i
                                                        class="fas fa-box"></i></span>
                                            </div>
                                            <input type="number" class="form-control" id="cantidad_stock"
                                                name="cantidad_stock" placeholder="Ingrese la cantidad en stock del libro"
                                                value="{{ $libro->cantidad_stock }}">
                                        </div>
                                        @error('cantidad_stock')
                                            <div class="alert text-danger p-0 m-0">
                                                <b>{{ 'Este campo es obligatorio.' }}</b>
                                            </div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="form-group" style="text-align: right;">
                                <a href="{{ url('libros') }}" class="btn btn-danger">Cancelar</a>
                                <button type="submit" class="btn btn-success">Guardar</button>
                            </div>
                        </form>
                    </div>
                @endif
            </div>
        </div>
    </div>
@stop

@section('css')

@stop

@section('js')

@stop
