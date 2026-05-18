<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit;
}
require_once '../config/db.php';

$busqueda = $_GET['buscar'] ?? '';
if ($busqueda != '') {
    $stmt = $pdo->prepare("SELECT * FROM productos WHERE nombre LIKE :busq OR descripcion LIKE :busq ORDER BY nombre");
    $stmt->execute(['busq' => "%$busqueda%"]);
    $productos = $stmt->fetchAll(PDO::FETCH_ASSOC);
} else {
    $productos = $pdo->query("SELECT * FROM productos ORDER BY nombre")->fetchAll(PDO::FETCH_ASSOC);
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Productos - Dulces Suspiros</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/estilo.css">
</head>
<body>

<div class="container" style="display: flex; justify-content: space-between; align-items: center; padding-top: 0.8rem;">
    <div class="logo-temp">
        <i class="fas fa-cupcake"></i>
        <div><span class="logo-texto">Dulces Suspiros</span><small>Productos</small></div>
    </div>
    <a href="crear.php" class="btn btn-primary"><i class="fas fa-plus"></i> Nuevo</a>
</div>

<div class="container">
    <h2><i class="fas fa-cake"></i> Nuestros productos</h2>
    <form method="GET" class="filtros">
        <input type="text" name="buscar" placeholder="Buscar por nombre o descripción" value="<?= htmlspecialchars($busqueda) ?>">
        <button type="submit" class="btn btn-secondary"><i class="fas fa-search"></i> Buscar</button>
        <?php if ($busqueda != ''): ?>
            <a href="index.php" class="btn btn-outline">Limpiar</a>
        <?php endif; ?>
    </form>

    <div class="productos-list">
        <?php if (count($productos) == 0): ?>
            <div class="alert alert-danger">No hay productos registrados.</div>
        <?php endif; ?>
        <?php foreach ($productos as $p): ?>
            <div class="card">
                <div style="display: flex; justify-content: space-between;">
                    <h3 style="margin:0; color:var(--menta);"><i class="fas fa-cookie-bite"></i> <?= htmlspecialchars($p['nombre']) ?></h3>
                    <div>
                        <a href="editar.php?id=<?= $p['id'] ?>" class="btn btn-outline"><i class="fas fa-edit"></i></a>
                        <a href="#" onclick="confirmarEliminar(<?= $p['id'] ?>)" class="btn btn-outline" style="color:#b34e3a;"><i class="fas fa-trash-alt"></i></a>
                    </div>
                </div>
                <p><i class="fas fa-align-left"></i> <?= htmlspecialchars($p['descripcion'] ?: 'Sin descripción') ?></p>
                <p><i class="fas fa-dollar-sign"></i> Precio: $<?= number_format($p['precio_venta'], 2) ?></p>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<div class="bottom-nav">
    <a href="../dashboard.php"><i class="fas fa-chart-line"></i><span>Inicio</span></a>
    <a href="../clientes/"><i class="fas fa-users"></i><span>Clientes</span></a>
    <a href="index.php" class="active"><i class="fas fa-cake"></i><span>Productos</span></a>
    <a href="../cotizaciones/"><i class="fas fa-file-invoice"></i><span>Cotis</span></a>
    <a href="../logout.php"><i class="fas fa-sign-out-alt"></i><span>Salir</span></a>
</div>

<script>
function confirmarEliminar(id) {
    if (confirm('¿Eliminar este producto?')) {
        window.location.href = 'eliminar.php?id=' + id;
    }
}
</script>
</body>
</html>