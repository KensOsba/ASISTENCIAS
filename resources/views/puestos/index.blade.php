@extends('adminlte::page')

@section('title', 'Puestos')

@section('content_header')
    <h1>Puestos</h1>
@stop

@section('content')
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <a href="{{ route('puestos.create') }}" class="btn btn-primary mb-3">Nuevo Puesto</a>

    <div class="card">
        <div class="card-body">
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Salario por hora</th>
                        <th>Jornada diaria (hrs)</th> {{-- Nueva columna --}}
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($puestos as $puesto)
                        <tr>
                            <td>{{ $puesto->id }}</td>
                            <td>{{ $puesto->nombre }}</td>
                            <td>${{ number_format($puesto->salario_hora, 2) }}</td>
                            <td>{{ $puesto->jornada_horas }} hrs</td> {{-- Mostrar jornada diaria --}}
                            <td>
                                <a href="{{ route('puestos.edit', $puesto->id) }}" class="btn btn-warning btn-sm">Editar</a>
                                <form action="{{ route('puestos.destroy', $puesto->id) }}" method="POST" class="d-inline" onsubmit="return confirm('¿Seguro que deseas eliminar este puesto?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Eliminar</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@stop
