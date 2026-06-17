@extends('adminlte::page')

@section('title', 'Editar Producto')

@section('content_header')
    <h1>{{ __('Editar Producto') }}</h1>
@stop

@section('content')
    <div id="content-wrapper">
        @include('productos.components.editContent')
    </div>
@stop
