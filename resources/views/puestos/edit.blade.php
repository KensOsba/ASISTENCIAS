@extends('adminlte::page')

@section('title', 'Editar Puesto')

@section('content_header')
    <h1>Editar Puesto</h1>
@stop

@section('content')
    <div class="card">
        <div class="card-body">
         <form action="{{ route('puestos.update', $puesto->id) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="form-group mb-3">
        <label>Nombre</label>
        <input type="text" name="nombre" class="form-control @error('nombre') is-invalid @enderror" 
               value="{{ old('nombre', $puesto->nombre) }}" required>
        @error('nombre')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="form-group mb-3">
        <label>Salario por hora</label>
        <input type="number" step="0.01" name="salario_hora" class="form-control @error('salario_hora') is-invalid @enderror" 
               value="{{ old('salario_hora', $puesto->salario_hora) }}" required>
        @error('salario_hora')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="form-group mb-3">
        <label>Jornada laboral (horas)</label>
        <input type="number" name="jornada_horas" class="form-control @error('jornada_horas') is-invalid @enderror" 
               value="{{ old('jornada_horas', $puesto->jornada_horas) }}" min="1" max="24" required>
        @error('jornada_horas')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <button type="submit" class="btn btn-success">Actualizar</button>
    <a href="{{ route('puestos.index') }}" class="btn btn-secondary">Cancelar</a>
</form>
        </div>
    </div>
@stop

