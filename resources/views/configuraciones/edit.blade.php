@extends('adminlte::page')

@section('title', 'Configuración Jornada Laboral')

@section('content_header')
    <h1>Jornada Laboral</h1>
@stop

@section('content')
@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<form action="{{ route('configuracion.jornada.update') }}" method="POST">
    @csrf
    <div class="mb-3">
        <label>Horas diarias</label>
        <input type="number" name="jornada_diaria" class="form-control" value="{{ $jornada }}" min="1" max="24" required>
    </div>
    <button type="submit" class="btn btn-success">Guardar</button>
</form>
@stop
