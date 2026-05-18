<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit;
}
require_once '../config/db.php';

$id = $_GET['id'];
$producto = $pdo->prepare("SELECT * FROM productos WHERE id = ?");
$producto->execute([$id]);
$producto = $producto->fetch(PDO::FETCH_ASSOC);
if (!$producto) {
    header("Location: index.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nombre = $_POST['nombre'];
    $descripcion = $_POST['descripcion'];
    $precio_venta = $_POST['precio_venta'];
    $stmt = $pdo->prepare("UPDATE productos SET nombre=?, descripcion=?, precio_venta=? WHERE id=?");
    $stmt->execute([$nombre, $descripcion, $precio_venta, $id]);
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Producto - Dulces Suspiros</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/estilo.css">
</head>
<body>
<div class="container">
    <div class="logo-temp" style="justify-content: center; margin: 1rem 0;">
        <i class="fas fa-cupcake"></i>
        <div><span class="logo-texto">Dulces Suspiros</span><small>Editar Producto</small></div>
    </div>
    <div class="card">
        <form method="POST">
            <label>Nombre *</label>
            <input type="text" name="nombre" value="<?= htmlspecialchars($producto['nombre']) ?>" required>
            <label>Descripción</label>
            <textarea name="descripcion" rows="2"><?= htmlspecialchars($producto['descripcion']) ?></textarea>
            <label>Precio de venta *</label>
            <input type="number" step="0.01" name="precio_venta" value="<?= $producto['precio_venta'] ?>" required>
            <div style="display: flex; gap:1rem; margin-top:1rem;">
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Actualizar</button>
                <a href="index.php" class="btn btn-outline">Cancelar</a>
            </div>
        </form>
    </div>
</div>
<div class="bottom-nav">
    <a href="../dashboard.php"><i class="fas fa-chart-line"></i><span>Inicio</span></a>
    <a href="../clientes/"><i class="fas fa-users"></i><span>Clientes</span></a>
    <a href="index.php" class="active"><i class="fas fa-cake"></i><span>Productos</span></a>
    <a href="../cotizaciones/"><i class="fas fa-file-invoice"></i><span>Cotis</span></a>
    <a href="../logout.php"><i class="fas fa-sign-out-alt"></i><span>Salir</span></a>
</div>
</body>
</html>