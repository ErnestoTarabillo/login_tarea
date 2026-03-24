<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Recuperar Contraseña</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="d-flex align-items-center py-4 bg-body-tertiary" style="height: 100vh;">
    <main class="w-100 m-auto" style="max-width: 330px; padding: 15px;">
        <form action="{{ route('password.email') }}" method="POST">
            @csrf
            <h1 class="h4 mb-3 fw-normal text-center">Recuperar Contraseña</h1>
            @if (session('status'))
                <div class="alert alert-success">{{ session('status') }}</div>
            @endif
            @if ($errors->any())
                <div class="alert alert-danger">{{ $errors->first() }}</div>
            @endif
            <div class="form-floating mb-3">
                <input type="email" name="email" class="form-control" required>
                <label>Correo electrónico</label>
            </div>
            <button class="btn btn-primary w-100 py-2" type="submit">Enviar enlace</button>
        </form>
    </main>
</body>
</html>