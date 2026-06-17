@extends('adminlte::page')

@section('title', 'Editar Factura')

@section('content_header')
    <h1>{{ __('Editar Factura') }}</h1>
@stop

@section('content')
    @include('facturas.components.createContent')
@endsection
