@extends('adminlte::page')

@section('title', 'Resultado Nómina')

@section('content_header')
    <h1>Nómina Generada</h1>
@stop

@section('content')
<div class="card">
    <div class="card-body">
        <h3>Nómina de {{ $nomina->user->name }}</h3>
        <p><strong>Empleado:</strong> {{ $nomina->user->numero_empleado }}</p>
        <p><strong>Puesto:</strong> {{ $nomina->user->puesto ? $nomina->user->puesto->nombre : '-' }}</p>
        <p><strong>Horas trabajadas:</strong> {{ $nomina->horas_trabajadas }}</p>
        <p><strong>Total a pagar:</strong> ${{ $nomina->total_pagar }}</p>
        <p><strong>Periodo:</strong> {{ $nomina->fecha_inicio }} a {{ $nomina->fecha_fin }}</p>

        <!-- Formulario POST para descargar PDF -->
        <form action="{{ route('nominas.exportar_pdf') }}" method="POST" class="d-inline">
            @csrf
            <input type="hidden" name="user_id" value="{{ $nomina->user_id }}">
            <input type="hidden" name="fecha_inicio" value="{{ $nomina->fecha_inicio }}">
            <input type="hidden" name="fecha_fin" value="{{ $nomina->fecha_fin }}">
            <button type="submit" class="btn btn-primary">Descargar PDF</button>
        </form>

        <a href="{{ route('nominas.index') }}" class="btn btn-secondary">Volver</a>
    </div>
</div>
@stop
