<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit;
}
require_once '../config/db.php';

$busqueda = $_GET['buscar'] ?? '';
if ($busqueda != '') {
    $stmt = $pdo->prepare("SELECT * FROM clientes WHERE nombre LIKE :busq OR email LIKE :busq OR telefono LIKE :busq ORDER BY nombre");
    $stmt->execute(['busq' => "%$busqueda%"]);
    $clientes = $stmt->fetchAll(PDO::FETCH_ASSOC);
} else {
    $clientes = $pdo->query("SELECT * FROM clientes ORDER BY nombre")->fetchAll(PDO::FETCH_ASSOC);
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
    <title>Clientes - Dulces Suspiros</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/estilo.css">
</head>
<body>

<div class="container" style="display: flex; justify-content: space-between; align-items: center; padding-top: 0.8rem;">
    <div class="logo-temp">
        <i class="fas fa-cupcake"></i>
        <div><span class="logo-texto">Dulces Suspiros</span><small>Clientes</small></div>
    </div>
    <a href="crear.php" class="btn btn-primary" style="padding: 0.5rem 1rem;"><i class="fas fa-plus"></i> Nuevo</a>
</div>

<div class="container">
    <h2><i class="fas fa-users"></i> Nuestros clientes</h2>
    
    <form method="GET" class="filtros">
        <input type="text" name="buscar" placeholder="Buscar por nombre, email o teléfono" value="<?= htmlspecialchars($busqueda) ?>">
        <button type="submit" class="btn btn-secondary"><i class="fas fa-search"></i> Buscar</button>
        <?php if ($busqueda != ''): ?>
            <a href="index.php" class="btn btn-outline">Limpiar</a>
        <?php endif; ?>
    </form>

    <div class="clientes-list">
        <?php if (count($clientes) == 0): ?>
            <div class="alert alert-danger">No hay clientes registrados.</div>
        <?php endif; ?>
        <?php foreach ($clientes as $c): ?>
            <div class="card">
                <div style="display: flex; justify-content: space-between; align-items: center;">
                    <h3 style="margin:0; color:var(--rosa);"><i class="fas fa-user-circle"></i> <?= htmlspecialchars($c['nombre']) ?></h3>
                    <div>
                        <a href="editar.php?id=<?= $c['id'] ?>" class="btn btn-outline" style="padding:0.3rem 0.8rem;"><i class="fas fa-edit"></i></a>
                        <a href="#" onclick="confirmarEliminar(<?= $c['id'] ?>)" class="btn btn-outline" style="padding:0.3rem 0.8rem; color:#b34e3a;"><i class="fas fa-trash-alt"></i></a>
                    </div>
                </div>
                <p><i class="fas fa-envelope"></i> <?= htmlspecialchars($c['email'] ?: '—') ?></p>
                <p><i class="fas fa-phone"></i> <?= htmlspecialchars($c['telefono'] ?: '—') ?></p>
                <p><i class="fas fa-map-marker-alt"></i> <?= htmlspecialchars($c['direccion'] ?: '—') ?></p>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<div class="bottom-nav">
    <a href="../dashboard.php"><i class="fas fa-chart-line"></i><span>Inicio</span></a>
    <a href="index.php" class="active"><i class="fas fa-users"></i><span>Clientes</span></a>
    <a href="../productos/"><i class="fas fa-cake"></i><span>Productos</span></a>
    <a href="../cotizaciones/"><i class="fas fa-file-invoice"></i><span>Cotis</span></a>
    <a href="../logout.php"><i class="fas fa-sign-out-alt"></i><span>Salir</span></a>
</div>

<script>
function confirmarEliminar(id) {
    if (confirm('¿Eliminar este cliente? Se perderán sus datos.')) {
        window.location.href = 'eliminar.php?id=' + id;
    }
}
</script>
</body>
</html>