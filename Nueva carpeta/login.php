<?php
session_start();
if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
    <title>Iniciar Sesión - Dulces Suspiros</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="assets/css/estilo.css">
    <style>
        .login-container {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(145deg, #FDF8F5 0%, #ffece5 100%);
            padding: 1rem;
        }
        .login-card {
            background: white;
            border-radius: 2rem;
            padding: 2rem 1.5rem;
            width: 100%;
            max-width: 400px;
            text-align: center;
            box-shadow: var(--sombra);
        }
        .login-logo {
            margin-bottom: 1.5rem;
        }
        .login-logo i {
            font-size: 3.5rem;
            color: var(--rosa);
        }
        .login-logo h1 {
            font-size: 2rem;
            margin: 0;
        }
        .btn-login {
            width: 100%;
            padding: 0.9rem;
            font-size: 1.1rem;
        }
    </style>
</head>
<body>
<div class="login-container">
    <div class="login-card">
        <div class="login-logo">
            <i class="fas fa-cake-candles"></i>
            <h1>Dulces Suspiros</h1>
            <p>Pastelería & Catering</p>
        </div>
        <?php if (isset($_GET['error'])): ?>
            <div class="alert alert-danger">Credenciales incorrectas</div>
        <?php endif; ?>
        <form method="POST" action="config/login_proceso.php">
            <input type="text" name="username" placeholder="Usuario" required autofocus>
            <input type="password" name="password" placeholder="Contraseña" required>
            <button type="submit" class="btn btn-primary btn-login"><i class="fas fa-arrow-right-to-bracket"></i> Ingresar</button>
        </form>
        <p style="margin-top: 1.5rem; font-size:0.8rem;">✨ El suspiro que se queda ✨</p>
    </div>
</div>
</body>
</html>