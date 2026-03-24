<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Nueva Contraseña</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="d-flex align-items-center py-4 bg-body-tertiary" style="height: 100vh;">
    <main class="w-100 m-auto" style="max-width: 330px; padding: 15px;">
        <form action="{{ route('password.update') }}" method="POST">
            @csrf
            <input type="hidden" name="token" value="{{ $token }}">
            <h1 class="h4 mb-3 fw-normal text-center">Nueva Contraseña</h1>
            @if ($errors->any())
                <div class="alert alert-danger">{{ $errors->first() }}</div>
            @endif
            <div class="form-floating mb-2">
                <input type="email" name="email" class="form-control" value="{{ $email ?? old('email') }}" required>
                <label>Correo electrónico</label>
            </div>
            <div class="form-floating mb-2">
                <input type="password" name="password" class="form-control" placeholder="Nueva contraseña" required>
                <label>Nueva contraseña</label>
            </div>
            <div class="form-floating mb-3">
                <input type="password" name="password_confirmation" class="form-control" placeholder="Confirmar" required>
                <label>Confirmar contraseña</label>
            </div>
            <button class="btn btn-primary w-100 py-2" type="submit">Restablecer</button>
        </form>
    </main>
</body>
</html>