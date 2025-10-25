<form action="{{ isset($usuario) ? route('usuarios.update', $usuario->id) : route('usuarios.store') }}" method="POST">
    @csrf
    @if(isset($usuario))
        @method('PUT')
    @endif

    <!-- Nombre -->
    <div class="mb-3">
        <label>Nombre</label>
        <input type="text" name="name" value="{{ old('name', isset($usuario) ? $usuario->name : '') }}" class="form-control" required>
    </div>

    

<div class="mb-3">
    <label>Email</label>
    <input type="email" name="email" 
        value="{{ old('email', isset($usuario) ? $usuario->email : '') }}" 
        class="form-control">
    <small class="text-muted">Opcional</small>
</div>


    <!-- Teléfono -->
    <div class="mb-3">
        <label>Teléfono</label>
        <input type="text" name="telefono" value="{{ old('telefono', isset($usuario) ? $usuario->telefono : '') }}" class="form-control">
    </div>

    <!-- Número de empleado -->
   


    <div class="mb-3">
    <label>Número de empleado</label>
    <input type="text" name="numero_empleado" 
           value="{{ old('numero_empleado', isset($usuario) ? $usuario->numero_empleado : '') }}" 
           class="form-control" required>
    @error('numero_empleado')
        <div class="text-danger mt-1">{{ $message }}</div>
    @enderror
</div>

    <!-- Contraseña -->
    <div class="mb-3">
        <label>Contraseña</label>
        <input type="password" name="password" class="form-control">
        @isset($usuario)
            <small class="text-muted">Déjalo vacío si no quieres cambiar la contraseña</small>
        @endisset
    </div>

    <!-- Rol -->
    <div class="mb-3">
        <label>Rol</label>
        <select name="role" class="form-control" required>
            @foreach ($roles as $rol)
                <option value="{{ $rol }}" 
                    @selected(old('role', isset($usuario) ? optional($usuario->roles->first())->name : '') == $rol)>
                    {{ $rol }}
                </option>
            @endforeach
        </select>
    </div>

    <!-- Puesto -->
    <div class="mb-3">
        <label>Puesto</label>
        <select name="puesto_id" class="form-control">
            <option value="">-- Selecciona --</option>
            @foreach ($puestos as $p)
                <option value="{{ $p->id }}" 
                    @selected(old('puesto_id', isset($usuario) ? $usuario->puesto_id : '') == $p->id)>
                    {{ $p->nombre }} ({{ $p->salario_hora }}/hr)
                </option>
            @endforeach
        </select>
    </div>

    <!-- Botones -->
    <div class="mb-3">
        <button type="submit" class="btn btn-primary">
            {{ isset($usuario) ? 'Actualizar Usuario' : 'Crear Usuario' }}
        </button>
        <a href="{{ route('usuarios.index') }}" class="btn btn-secondary">Cancelar</a>
    </div>
</form>
