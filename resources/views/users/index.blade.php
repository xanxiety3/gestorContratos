<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de Usuarios - Gestor de Contratos</title>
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
            max-width: 900px;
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

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 1rem;
        }

        th, td {
            padding: 0.8rem;
            border: 1px solid #ccc;
            text-align: left;
        }

        th {
            background-color: #3B5998;
            color: #fff;
        }

        .actions a, .actions button {
            margin-right: 0.5rem;
            text-decoration: none;
            color: #fff;
            padding: 0.3rem 0.6rem;
            border-radius: 4px;
            font-size: 0.9rem;
            border: none;
            cursor: pointer;
        }

        .edit {
            background-color: #4CAF50;
        }

        .edit:hover {
            background-color: #45a049;
        }

        .delete {
            background-color: #f44336;
        }

        .delete:hover {
            background-color: #da190b;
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
    <h1>Lista de Usuarios</h1>

    <a href="{{ route('users.create') }}" style="display:inline-block; margin-bottom:1rem; padding:0.5rem 1rem; background-color:#3B5998; color:#fff; text-decoration:none; border-radius:5px;">+ Crear Usuario</a>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Email</th>
                <th>Rol</th>
                <th>Estado</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach($users as $user)
                <tr>
                    <td>{{ $user->id }}</td>
                    <td>{{ $user->name }}</td>
                    <td>{{ $user->email }}</td>
                    <td>{{ $user->role->name ?? 'Sin rol' }}</td>
                    <td>{{ ucfirst($user->status) }}</td>
                    <td class="actions">
                        <a href="{{ route('users.edit', $user->id) }}" class="edit">Editar</a>

                        <form action="{{ route('users.destroy', $user->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="delete" onclick="return confirm('¿Seguro que quieres eliminar este usuario?')">Eliminar</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="back-link">
        <a href="{{ url('/dashboard') }}">← Volver al Dashboard</a>
    </div>
</div>

</body>
</html>
