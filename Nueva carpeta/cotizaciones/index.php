<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit;
}
require_once '../config/db.php';

$folio = $_GET['folio'] ?? '';
$fecha_desde = $_GET['fecha_desde'] ?? '';
$fecha_hasta = $_GET['fecha_hasta'] ?? '';
$cliente_id = $_GET['cliente_id'] ?? '';

$sql = "SELECT c.*, cl.nombre as cliente_nombre FROM cotizaciones c JOIN clientes cl ON c.cliente_id = cl.id WHERE 1=1";
$params = [];

if ($folio != '') {
    $sql .= " AND c.folio LIKE :folio";
    $params[':folio'] = "%$folio%";
}
if ($fecha_desde != '') {
    $sql .= " AND c.fecha >= :fecha_desde";
    $params[':fecha_desde'] = $fecha_desde;
}
if ($fecha_hasta != '') {
    $sql .= " AND c.fecha <= :fecha_hasta";
    $params[':fecha_hasta'] = $fecha_hasta;
}
if ($cliente_id != '') {
    $sql .= " AND c.cliente_id = :cliente_id";
    $params[':cliente_id'] = $cliente_id;
}
$sql .= " ORDER BY c.fecha DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$cotizaciones = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Lista de clientes para el filtro
$clientes = $pdo->query("SELECT id, nombre FROM clientes ORDER BY nombre")->fetchAll();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Historial de Cotizaciones - Dulces Suspiros</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/estilo.css">
</head>
<body>

<div class="container" style="display: flex; justify-content: space-between; align-items: center; padding-top: 0.8rem;">
    <div class="logo-temp">
        <i class="fas fa-cupcake"></i>
        <div><span class="logo-texto">Dulces Suspiros</span><small>Cotizaciones</small></div>
    </div>
    <a href="nueva.php" class="btn btn-primary"><i class="fas fa-plus"></i> Nueva</a>
</div>

<div class="container">
    <h2><i class="fas fa-history"></i> Historial</h2>
    <form method="GET" class="filtros">
        <input type="text" name="folio" placeholder="Folio" value="<?= htmlspecialchars($folio) ?>">
        <input type="date" name="fecha_desde" value="<?= $fecha_desde ?>">
        <input type="date" name="fecha_hasta" value="<?= $fecha_hasta ?>">
        <select name="cliente_id">
            <option value="">Todos los clientes</option>
            <?php foreach ($clientes as $cl): ?>
                <option value="<?= $cl['id'] ?>" <?= $cliente_id == $cl['id'] ? 'selected' : '' ?>><?= htmlspecialchars($cl['nombre']) ?></option>
            <?php endforeach; ?>
        </select>
        <button type="submit" class="btn btn-secondary"><i class="fas fa-filter"></i> Filtrar</button>
        <a href="index.php" class="btn btn-outline">Limpiar</a>
    </form>

    <div class="table-responsive">
        <table>
            <thead>
                <tr><th>Folio</th><th>Cliente</th><th>Fecha</th><th>Total</th><th>Estado</th><th>Acciones</th></tr>
            </thead>
            <tbody>
            <?php foreach ($cotizaciones as $c): ?>
                <tr>
                    <td data-label="Folio"><?= htmlspecialchars($c['folio']) ?></td>
                    <td data-label="Cliente"><?= htmlspecialchars($c['cliente_nombre']) ?></td>
                    <td data-label="Fecha"><?= date('d/m/Y', strtotime($c['fecha'])) ?></td>
                    <td data-label="Total">$<?= number_format($c['total'], 2) ?></td>
                    <td data-label="Estado"><span style="background:<?= estadoColor($c['estado']) ?>; padding:0.2rem 0.8rem; border-radius:2rem;"><?= $c['estado'] ?></span></td>
                    <td data-label="Acciones">
                        <div style="display: flex; gap:0.3rem; flex-wrap:wrap;">
                            <a href="ver.php?id=<?= $c['id'] ?>" class="btn btn-outline" style="padding:0.2rem 0.5rem;"><i class="fas fa-eye"></i></a>
                            <?php if ($c['estado'] == 'Pendiente'): ?>
                                <a href="editar.php?id=<?= $c['id'] ?>" class="btn btn-outline" style="padding:0.2rem 0.5rem;"><i class="fas fa-edit"></i></a>
                                <a href="aprobar.php?id=<?= $c['id'] ?>" class="btn btn-secondary" style="padding:0.2rem 0.5rem;" onclick="return confirm('¿Aprobar esta cotización?')"><i class="fas fa-check"></i></a>
                                <a href="anular.php?id=<?= $c['id'] ?>" class="btn btn-outline" style="padding:0.2rem 0.5rem; color:#b34e3a;" onclick="return confirm('¿Anular?')"><i class="fas fa-ban"></i></a>
                            <?php else: ?>
                                <a href="recotizar.php?id=<?= $c['id'] ?>" class="btn btn-secondary" style="padding:0.2rem 0.5rem;"><i class="fas fa-copy"></i> Recotizar</a>
                            <?php endif; ?>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="bottom-nav">
    <a href="../dashboard.php"><i class="fas fa-chart-line"></i><span>Inicio</span></a>
    <a href="../clientes/"><i class="fas fa-users"></i><span>Clientes</span></a>
    <a href="../productos/"><i class="fas fa-cake"></i><span>Productos</span></a>
    <a href="index.php" class="active"><i class="fas fa-file-invoice"></i><span>Cotis</span></a>
    <a href="../logout.php"><i class="fas fa-sign-out-alt"></i><span>Salir</span></a>
</div>

</body>
</html>
<?php
function estadoColor($estado) {
    return match($estado) {
        'Pendiente' => '#F4A2B6',
        'Aprobada' => '#AEE2CF',
        'Cancelada' => '#d9b4a6',
        'Re-cotizada' => '#f7d6c4',
        default => '#ccc'
    };
}
?>