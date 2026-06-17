@extends('adminlte::page')

@section('title', 'Nueva Factura')

@section('content_header')
    <h1>{{ __('Nueva Factura') }}</h1>
@stop

@section('content')
    @include('facturas.components.createContent')
@endsection
