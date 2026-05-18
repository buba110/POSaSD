<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit;
}
require_once '../config/db.php';

$id = $_GET['id'] ?? 0;
$stmt = $pdo->prepare("SELECT c.*, cl.nombre as cliente_nombre, cl.email, cl.telefono FROM cotizaciones c JOIN clientes cl ON c.cliente_id = cl.id WHERE c.id = ?");
$stmt->execute([$id]);
$cotizacion = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$cotizacion) {
    header("Location: index.php");
    exit;
}
$detalles = $pdo->prepare("SELECT * FROM cotizacion_detalle WHERE cotizacion_id = ?");
$detalles->execute([$id]);
$detalles = $detalles->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ver Cotización #<?= $cotizacion['folio'] ?> - Dulces Suspiros</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/estilo.css">
</head>
<body>
<div class="container">
    <div class="logo-temp" style="justify-content: space-between;">
        <div><i class="fas fa-cupcake"></i> <span class="logo-texto">Dulces Suspiros</span></div>
        <a href="index.php" class="btn btn-outline"><i class="fas fa-arrow-left"></i> Volver</a>
    </div>
    <div class="card">
        <h2>Cotización <?= htmlspecialchars($cotizacion['folio']) ?></h2>
        <p><strong>Cliente:</strong> <?= htmlspecialchars($cotizacion['cliente_nombre']) ?></p>
        <p><strong>Email:</strong> <?= htmlspecialchars($cotizacion['email']) ?></p>
        <p><strong>Teléfono:</strong> <?= htmlspecialchars($cotizacion['telefono']) ?></p>
        <p><strong>Fecha:</strong> <?= date('d/m/Y H:i', strtotime($cotizacion['fecha'])) ?></p>
        <p><strong>Estado:</strong> <span style="background:<?= estadoColor($cotizacion['estado']) ?>; padding:0.2rem 1rem; border-radius:2rem;"><?= $cotizacion['estado'] ?></span></p>
        <p><strong>IVA Global:</strong> <?= $cotizacion['iva_global'] ?>%</p>
        <p><strong>Tipo de cambio:</strong> $<?= number_format($cotizacion['tipo_cambio'], 2) ?></p>
        <p><strong>Observaciones:</strong> <?= nl2br(htmlspecialchars($cotizacion['observaciones'])) ?></p>
        
        <h3>Productos</h3>
        <div class="table-responsive">
            <table class="productos-table">
                <thead><tr><th>Producto</th><th>Cantidad</th><th>Precio</th><th>Subtotal</th></tr></thead>
                <tbody>
                <?php $subtotal = 0; foreach ($detalles as $d): 
                    $sub = $d['cantidad'] * $d['precio'];
                    $subtotal += $sub;
                ?>
                    <tr>
                        <td><?= htmlspecialchars($d['producto']) ?></td>
                        <td><?= $d['cantidad'] ?></td>
                        <td>$<?= number_format($d['precio'], 2) ?></td>
                        <td>$<?= number_format($sub, 2) ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <div style="text-align: right;">
            <p><strong>Subtotal:</strong> $<?= number_format($subtotal, 2) ?></p>
            <p><strong>IVA (<?= $cotizacion['iva_global'] ?>%):</strong> $<?= number_format($subtotal * $cotizacion['iva_global'] / 100, 2) ?></p>
            <p><strong>Total:</strong> $<?= number_format($cotizacion['total'], 2) ?></p>
        </div>
        
        <div style="display: flex; flex-wrap: wrap; gap:0.5rem; margin-top:1rem;">
            <a href="imprimir.php?id=<?= $id ?>" target="_blank" class="btn btn-primary"><i class="fas fa-print"></i> Imprimir</a>
            <?php if ($cotizacion['estado'] == 'Pendiente'): ?>
                <a href="editar.php?id=<?= $id ?>" class="btn btn-secondary"><i class="fas fa-edit"></i> Editar</a>
                <a href="aprobar.php?id=<?= $id ?>" class="btn btn-secondary" onclick="return confirm('¿Aprobar esta cotización?')"><i class="fas fa-check"></i> Aprobar</a>
                <a href="anular.php?id=<?= $id ?>" class="btn btn-outline" onclick="return confirm('¿Anular?')"><i class="fas fa-ban"></i> Anular</a>
            <?php else: ?>
                <a href="recotizar.php?id=<?= $id ?>" class="btn btn-secondary"><i class="fas fa-copy"></i> Recotizar</a>
            <?php endif; ?>
        </div>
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