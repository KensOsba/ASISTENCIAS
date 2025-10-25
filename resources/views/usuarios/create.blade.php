@extends('adminlte::page')

@section('title', 'Crear Usuario')

@section('content_header')
    <h1>Crear Usuario</h1>
@stop

@section('content')
    <form action="{{ route('usuarios.store') }}" method="POST">
        @csrf
        @include('usuarios.partials.form')
        
    </form>
@stop
