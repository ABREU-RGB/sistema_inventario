{{-- Heredamos el diseño maestro original de AdminLTE --}}
@extends('adminlte::page')

{{-- Aquí inyectamos tus estilos CSS personalizados --}}
@section('css')
    <link rel="stylesheet" href="{{ asset('css/index.css') }}">
    <link rel="stylesheet" href="{{ asset('css/buscador.css') }}">
@stop

{{-- Creamos el puente (hueco) para que tus vistas envíen su HTML --}}
@section('content')
    @yield('contenido_vista')
@stop