@extends('adminlte::page')

@section('title', 'Asistencias')

@section('content_header')
    <h1>Registro de Asistencias</h1>
@stop

@section('content')

@if (session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif
@if (session('info'))
    <div class="alert alert-warning">{{ session('info') }}</div>
@endif

@role('Empleado')
    <form action="{{ route('asistencias.registrar') }}" method="POST" id="formGPS">
        @csrf
        <input type="hidden" name="latitud" id="latitud">
        <input type="hidden" name="longitud" id="longitud">
        <button type="submit" class="btn btn-primary mb-3">Registrar entrada/salida</button>
    </form>

    <script>
        // Capturar ubicación GPS
        document.getElementById('formGPS').addEventListener('submit', (e) => {
            e.preventDefault();
            if (navigator.geolocation) {
                navigator.geolocation.getCurrentPosition((pos) => {
                    document.getElementById('latitud').value = pos.coords.latitude;
                    document.getElementById('longitud').value = pos.coords.longitude;
                    e.target.submit();
                }, () => alert('No se pudo obtener la ubicación.'));
            } else {
                alert('Tu navegador no soporta geolocalización.');
            }
        });
    </script>
@endrole

<table class="table table-bordered">
    <thead>
        <tr>
            @role(['Administrador', 'Supervisor'])
                <th>Empleado</th>
            @endrole
            <th>Fecha</th>
            <th>Hora Entrada</th>
            <th>Hora Salida</th>
            <th>Estado</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($asistencias as $a)
            <tr>
                @role(['Administrador', 'Supervisor'])
                    <td>{{ $a->user->name }}</td>
                @endrole
                <td>{{ $a->fecha }}</td>
                <td>{{ $a->hora_entrada ?? '-' }}</td>
                <td>{{ $a->hora_salida ?? '-' }}</td>
                <td>{{ $a->estado }}</td>
            </tr>
        @endforeach
    </tbody>
</table>

{{ $asistencias->links() }}
@stop
