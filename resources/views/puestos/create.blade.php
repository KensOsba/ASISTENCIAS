@extends('adminlte::page')

@section('title', 'Crear Puesto')

@section('content_header')
    <h1>Crear Puesto</h1>
@stop

@section('content')
    <div class="card">
        <div class="card-body">
            <form action="{{ route('puestos.store') }}" method="POST">
                @csrf

                <div class="form-group mb-3">
                    <label>Nombre</label>
                    <input type="text" name="nombre" class="form-control @error('nombre') is-invalid @enderror" value="{{ old('nombre') }}" required>
                    @error('nombre')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group mb-3">
                    <label>Salario por hora</label>
                    <input type="number" step="0.01" name="salario_hora" class="form-control @error('salario_hora') is-invalid @enderror" value="{{ old('salario_hora') }}" required>
                    @error('salario_hora')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group mb-3">
                    <label>Jornada laboral (horas)</label>
                   
                    <input type="number" name="jornada_horas" class="form-control @error('jornada_horas') is-invalid @enderror" value="{{ old('jornada_horas') }}" min="1" max="24" required>

                    @error('jornada_horas')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="btn btn-success">Guardar</button>
                <a href="{{ route('puestos.index') }}" class="btn btn-secondary">Cancelar</a>
            </form>
        </div>
    </div>
@stop
