<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <style>
        body { font-family: Arial; background: #f4f6f8; padding: 50px; }
        .container { max-width: 400px; margin:auto; background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
        h2 { text-align: center; }
        label { display:block; margin-top:15px; font-weight:bold; }
        input[type="email"], input[type="password"] { width:100%; padding:8px; margin-top:5px; border-radius:5px; border:1px solid #ccc; }
        button { width:100%; padding:10px; margin-top:20px; background:#3B5998; color:#fff; border:none; border-radius:5px; cursor:pointer; }
        button:hover { background:#2d4373; }
        .error { color:red; margin-top:5px; }
    </style>
</head>
<body>
<div class="container">
    <h2>Login</h2>
    <form method="POST" action="{{ route('login.submit') }}">
        @csrf
        <label for="email">Email</label>
        <input type="email" name="email" id="email" required value="{{ old('email') }}">
        @error('email') <div class="error">{{ $message }}</div> @enderror

        <label for="password">Contraseña</label>
        <input type="password" name="password" id="password" required>
        @error('password') <div class="error">{{ $message }}</div> @enderror

        <button type="submit">Ingresar</button>
    </form>
</div>
</body>
</html>
