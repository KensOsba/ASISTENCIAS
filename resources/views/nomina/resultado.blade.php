@extends('adminlte::page')

@section('title', 'Resultado Nómina')

@section('content_header')
    <h1>Nómina del {{ $request->fecha_inicio }} al {{ $request->fecha_fin }}</h1>
@stop

@section('content')
@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="card">
    <div class="card-body">
        <a href="{{ route('nominas.index') }}" class="btn btn-secondary mb-3">Volver</a>

        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>Empleado</th>
                    <th>Puesto</th>
                    <th>Horas Trabajadas</th>
                    <th>Salario por Hora</th>
                    <th>Total a Pagar</th>
                </tr>
            </thead>
            <tbody>
                @foreach($nominas as $nomina)
                    <tr>
                        <td>{{ $nomina['usuario']->name }}</td>
                        <td>{{ $nomina['usuario']->puesto ? $nomina['usuario']->puesto->nombre : '-' }}</td>
                        <td>{{ number_format($nomina['horas_trabajadas'], 2) }}</td>
                        <td>${{ $nomina['usuario']->puesto ? number_format($nomina['usuario']->puesto->salario_hora, 2) : '0.00' }}</td>
                        <td>${{ number_format($nomina['total'], 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <form action="{{ route('nominas.exportar_pdf') }}" method="POST" class="mb-3">
    @csrf
    <input type="hidden" name="fecha_inicio" value="{{ $request->fecha_inicio }}">
    <input type="hidden" name="fecha_fin" value="{{ $request->fecha_fin }}">
    <button type="submit" class="btn btn-primary">Exportar PDF</button>
</form>
    </div>
</div>
@stop
