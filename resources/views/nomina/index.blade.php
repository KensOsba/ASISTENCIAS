@extends('adminlte::page')

@section('title', 'Generar Nómina')

@section('content_header')
    <h1>Generar Nómina</h1>
@stop

@section('content')
<div class="card">
    <div class="card-body">

      <table class="table table-bordered">
    <thead>
        <tr>
            <th>#</th>
            <th>Nombre</th>
            <th>Número de empleado</th>
            <th>Puesto</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        @foreach($usuarios as $index => $usuario)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $usuario->name }}</td>
                <td>{{ $usuario->numero_empleado }}</td>
                <td>{{ $usuario->puesto ? $usuario->puesto->nombre : '-' }}</td>
                <td>
                    <form action="{{ route('nominas.generar') }}" method="POST" class="d-inline">
                        @csrf
                        <input type="hidden" name="user_id" value="{{ $usuario->id }}">
                        <input type="date" name="fecha_inicio" required>
                        <input type="date" name="fecha_fin" required>
                        <button type="submit" class="btn btn-success btn-sm">Generar Nómina</button>
                    </form>
                </td>
            </tr>
        @endforeach
    </tbody>
</table>

    </div>
</div>
@stop
