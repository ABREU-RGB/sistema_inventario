@extends('adminlte::page')

@section('title', 'Editar Cliente')

@section('content_header')
    <h1>{{ __('Editar Cliente') }}</h1>
@stop

@section('content')
    <div id="content-wrapper">
        @include('clientes.components.editContent')
    </div>
@stop
