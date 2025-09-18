<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Crear Usuario</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f6f8; padding: 20px; }
        .container { max-width: 900px; margin: auto; background: #fff; padding: 25px; border-radius: 8px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); display: flex; gap: 20px; }
        .form-section { flex: 2; }
        .summary-section { flex: 1; background: #f9f9f9; padding: 15px; border-radius: 5px; }
        h2, h3 { margin-top: 0; }
        label { display: block; margin-top: 15px; font-weight: bold; }
        input[type="text"], input[type="email"], input[type="password"], select {
            width: 100%; padding: 8px; margin-top: 5px; border: 1px solid #ccc; border-radius: 5px;
        }
        .permissions { margin-top: 15px; }
        .permissions label { font-weight: normal; display: block; margin-top: 5px; }
        button { margin-top: 20px; padding: 12px; background: #3B5998; color: #fff; border: none; border-radius: 5px; font-size: 16px; cursor: pointer; width: 100%; }
        button:hover { background: #2d4373; }
        ul { padding-left: 20px; }
    </style>
</head>
<body>
    <div class="container">
        <!-- FORMULARIO -->
        <div class="form-section">
            <h2>Crear Usuario</h2>

            <form method="POST" action="{{ route('users.store') }}">
                @csrf

                {{-- Nombre --}}
                <label for="name">Nombre:</label>
                <input type="text" id="name" name="name" value="{{ old('name') }}" required>
                @error('name') <div style="color:red">{{ $message }}</div> @enderror

                {{-- Email --}}
                <label for="email">Email:</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" required>
                @error('email') <div style="color:red">{{ $message }}</div> @enderror

                {{-- Contraseña --}}
                <label for="password">Contraseña:</label>
                <input type="password" id="password" name="password" required>
                @error('password') <div style="color:red">{{ $message }}</div> @enderror

                {{-- Confirmar Contraseña --}}
                <label for="password_confirmation">Confirmar Contraseña:</label>
                <input type="password" id="password_confirmation" name="password_confirmation" required>

                {{-- Rol (select dinámico) --}}
                <label for="role_id">Rol:</label>
                <select id="role_id" name="role_id" required>
                    <option value="">-- Seleccione un rol --</option>
                    @foreach($roles as $role)
                        <option value="{{ $role->id }}" {{ old('role_id') == $role->id ? 'selected' : '' }}>
                            {{ $role->name }}
                        </option>
                    @endforeach
                </select>
                @error('role_id') <div style="color:red">{{ $message }}</div> @enderror

                {{-- Permisos opcionales (checkboxes dinámicos) --}}
                <div class="permissions">
                    <strong>Permisos Opcionales:</strong>
                    @foreach($permissions as $perm)
                        <label>
                            <input type="checkbox" name="permissions[]" value="{{ $perm->id }}"
                                {{ (is_array(old('permissions')) && in_array($perm->id, old('permissions'))) ? 'checked' : '' }}>
                            {{ $perm->name }}
                        </label>
                    @endforeach
                    @error('permissions') <div style="color:red">{{ $message }}</div> @enderror
                </div>

                <button type="submit">Crear Usuario</button>
            </form>
        </div>

        <!-- RESUMEN DE ROLES Y PERMISOS -->
        <div class="summary-section">
            <h3>Roles Disponibles</h3>
            <ul>
                @foreach($roles as $role)
                    <li>{{ $role->name }} - {{ $role->description ?? '-' }}</li>
                @endforeach
            </ul>

            <h3>Permisos Disponibles</h3>
            <ul>
                @foreach($permissions as $perm)
                    <li>{{ $perm->name }} - {{ $perm->description ?? '-' }}</li>
                @endforeach
            </ul>
        </div>
    </div>
</body>
</html>
