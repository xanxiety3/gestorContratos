<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            padding: 30px;
        }
        h1 {
            margin-bottom: 20px;
        }
        .menu {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }
        .menu a {
            display: inline-block;
            padding: 10px 15px;
            background-color: #3B5998;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            width: 200px;
        }
        .menu a:hover {
            background-color: #2d4373;
        }
    </style>
</head>
<body>
    <h1>Dashboard</h1>
    <div class="menu">
        <a href="{{ route('roles.create') }}">Crear Rol</a>
        <a href="{{ route('permissions.create') }}">Crear Permiso</a>
        <a href="{{ route('users.create') }}">Crear Usuario</a>
        <!-- Agrega más enlaces según necesites -->
    </div>
</body>
</html>
