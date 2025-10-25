@extends('adminlte::page')

@section('title', 'Asignar Puesto a Usuario')

@section('content_header')
    <h1>Asignar Puesto</h1>
@stop

@section('content')
<div class="card">
    <div class="card-body">
        <form action="{{ route('usuarios.asignar_puesto_store') }}" method="POST">
            @csrf

            <!-- Usuario (solo muestra el usuario seleccionado) -->
            <div class="form-group mb-3">
                <label>Usuario</label>
                <input type="text" class="form-control" value="{{ $usuario->name }} ({{ $usuario->email }})" disabled>
                <input type="hidden" name="user_id" value="{{ $usuario->id }}">
            </div>

            <!-- Puesto -->
            <div class="form-group mb-3">
                <label>Puesto</label>
                <select name="puesto_id" class="form-control @error('puesto_id') is-invalid @enderror" required>
                    <option value="">Seleccione un puesto</option>
                    @foreach($puestos as $puesto)
                        <option value="{{ $puesto->id }}" @selected(old('puesto_id', $usuario->puesto_id) == $puesto->id)>
                            {{ $puesto->nombre }}
                        </option>
                    @endforeach
                </select>
                @error('puesto_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn btn-success">Asignar</button>
            <a href="{{ route('usuarios.index') }}" class="btn btn-secondary">Cancelar</a>
        </form>
    </div>
</div>
@stop
