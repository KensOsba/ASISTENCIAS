@extends('adminlte::page')

@section('title', 'Usuarios')

@section('content_header')
    <h1>Gestión de Usuarios</h1>
@stop

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <a href="{{ route('usuarios.create') }}" class="btn btn-success">➕ Nuevo Usuario</a>

        <!-- 🔍 Buscador rápido -->
        <div class="input-group" style="width: 300px;">
            <input type="text" id="buscador" class="form-control" placeholder="Buscar usuario...">
            <span class="input-group-text"><i class="fas fa-search"></i></span>
        </div>
    </div>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered table-hover" id="tablaUsuarios">
        <thead class="table-dark text-center">
            <tr>
                <th>#</th>
                <th>N° Empleado</th>
                <th>Nombre</th>
                <th>Teléfono</th>
                <th>Puesto</th>
                <th>Correo</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody class="text-center">
            @foreach($usuarios as $index => $usuario)
                <tr>
                    <!-- Enumerador -->
                    <td>{{ $loop->iteration + ($usuarios->currentPage() - 1) * $usuarios->perPage() }}</td>

                    <!-- N° Empleado -->
                    <td>{{ $usuario->numero_empleado ?? '—' }}</td>

                    <!-- Nombre -->
                    <td>{{ $usuario->name }}</td>

                    <!-- Teléfono -->
                    <td>{{ $usuario->telefono ?? '—' }}</td>

                    <!-- Puesto -->
                    <td>{{ $usuario->puesto ? $usuario->puesto->nombre : '—' }}</td>

                    <!-- Email -->
                    <td>{{ $usuario->email }}</td>

                    <!-- Acciones -->
                    <td>
                        <a href="{{ route('usuarios.asignar_puesto', $usuario->id) }}" class="btn btn-info btn-sm">
                            <i class="fas fa-briefcase"></i>
                        </a>
                        <a href="{{ route('usuarios.edit', $usuario->id) }}" class="btn btn-warning btn-sm">
                            <i class="fas fa-edit"></i>
                        </a>
                        <form action="{{ route('usuarios.destroy', $usuario->id) }}" method="POST" class="d-inline" onsubmit="return confirm('¿Seguro que deseas eliminar este usuario?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="d-flex justify-content-center mt-3">
        {{ $usuarios->links() }}
    </div>

    <!-- 🧠 Buscador rápido con JavaScript -->
    <script>
        document.getElementById('buscador').addEventListener('keyup', function() {
            const filtro = this.value.toLowerCase();
            const filas = document.querySelectorAll('#tablaUsuarios tbody tr');

            filas.forEach(fila => {
                const textoFila = fila.textContent.toLowerCase();
                fila.style.display = textoFila.includes(filtro) ? '' : 'none';
            });
        });
    </script>
@stop
