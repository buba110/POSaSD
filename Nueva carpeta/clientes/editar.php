<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit;
}
require_once '../config/db.php';

$id = $_GET['id'];
$cliente = $pdo->prepare("SELECT * FROM clientes WHERE id = ?");
$cliente->execute([$id]);
$cliente = $cliente->fetch(PDO::FETCH_ASSOC);
if (!$cliente) {
    header("Location: index.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nombre = $_POST['nombre'];
    $email = $_POST['email'];
    $telefono = $_POST['telefono'];
    $direccion = $_POST['direccion'];
    $stmt = $pdo->prepare("UPDATE clientes SET nombre=?, email=?, telefono=?, direccion=? WHERE id=?");
    $stmt->execute([$nombre, $email, $telefono, $direccion, $id]);
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Cliente - Dulces Suspiros</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/estilo.css">
</head>
<body>
<div class="container">
    <div class="logo-temp" style="justify-content: center; margin: 1rem 0;">
        <i class="fas fa-cupcake"></i>
        <div><span class="logo-texto">Dulces Suspiros</span><small>Editar Cliente</small></div>
    </div>
    <div class="card">
        <form method="POST">
            <label>Nombre *</label>
            <input type="text" name="nombre" value="<?= htmlspecialchars($cliente['nombre']) ?>" required>
            <label>Email</label>
            <input type="email" name="email" value="<?= htmlspecialchars($cliente['email']) ?>">
            <label>Teléfono</label>
            <input type="text" name="telefono" value="<?= htmlspecialchars($cliente['telefono']) ?>">
            <label>Dirección</label>
            <textarea name="direccion" rows="2"><?= htmlspecialchars($cliente['direccion']) ?></textarea>
            <div style="display: flex; gap:1rem; margin-top:1rem;">
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Actualizar</button>
                <a href="index.php" class="btn btn-outline">Cancelar</a>
            </div>
        </form>
    </div>
</div>
<div class="bottom-nav">
    <a href="../dashboard.php"><i class="fas fa-chart-line"></i><span>Inicio</span></a>
    <a href="index.php" class="active"><i class="fas fa-users"></i><span>Clientes</span></a>
    <a href="../productos/"><i class="fas fa-cake"></i><span>Productos</span></a>
    <a href="../cotizaciones/"><i class="fas fa-file-invoice"></i><span>Cotis</span></a>
    <a href="../logout.php"><i class="fas fa-sign-out-alt"></i><span>Salir</span></a>
</div>
</body>
</html>