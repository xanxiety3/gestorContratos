<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Rol - Gestor de Contratos</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f6f8;
            margin: 0;
            padding: 0;
        }

        header {
            background-color: #3B5998;
            color: #fff;
            padding: 1rem;
            text-align: center;
        }

        .container {
            max-width: 600px;
            margin: 2rem auto;
            padding: 1rem 2rem;
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.1);
        }

        h1 {
            text-align: center;
            margin-bottom: 1.5rem;
        }

        form {
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }

        label {
            font-weight: bold;
        }

        input[type="text"], textarea, select {
            padding: 0.5rem;
            border: 1px solid #ccc;
            border-radius: 5px;
            width: 100%;
            box-sizing: border-box;
        }

        .permissions {
            display: flex;
            flex-wrap: wrap;
            gap: 0.5rem;
        }

        .permissions label {
            font-weight: normal;
        }

        button {
            padding: 0.8rem;
            background-color: #3B5998;
            color: #fff;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        button:hover {
            background-color: #2d4373;
        }

        .back-link {
            margin-top: 1rem;
            text-align: center;
        }

        .back-link a {
            text-decoration: none;
            color: #3B5998;
        }
    </style>
</head>
<body>

<header>
    <h2>Gestor de Contratos</h2>
</header>

<div class="container">
    <h1>Editar Rol: {{ $role->name }}</h1>

    @if ($errors->any())
        <div style="color:red;">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('roles.update', $role->id) }}" method="POST">
        @csrf
        @method('PUT')

        <label for="name">Nombre del Rol</label>
        <input type="text" id="name" name="name" value="{{ old('name', $role->name) }}" required>

        <label for="description">Descripción</label>
        <textarea id="description" name="description">{{ old('description', $role->description) }}</textarea>

        <label for="status">Estado</label>
        <select name="status" id="status" required>
            <option value="active" {{ $role->status === 'active' ? 'selected' : '' }}>Activo</option>
            <option value="inactive" {{ $role->status === 'inactive' ? 'selected' : '' }}>Inactivo</option>
        </select>

        <label>Permisos</label>
        <div class="permissions">
            @foreach($permissions as $permission)
                <label>
                    <input type="checkbox" name="permissions[]" value="{{ $permission->id }}"
                        {{ $role->permissions->contains($permission->id) ? 'checked' : '' }}>
                    {{ $permission->description }}
                </label>
            @endforeach
        </div>

        <button type="submit">Actualizar Rol</button>
    </form>

    <div class="back-link">
        <a href="{{ route('roles.index') }}">← Volver a la lista de roles</a>
    </div>
</div>

</body>
</html>
