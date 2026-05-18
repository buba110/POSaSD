<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
require_once 'config/db.php';

// Obtener métricas
$totalClientes = $pdo->query("SELECT COUNT(*) FROM clientes")->fetchColumn();
$totalProductos = $pdo->query("SELECT COUNT(*) FROM productos")->fetchColumn();
$totalCotizaciones = $pdo->query("SELECT COUNT(*) FROM cotizaciones")->fetchColumn();
$cotizacionesMes = $pdo->query("SELECT COUNT(*) FROM cotizaciones WHERE MONTH(fecha) = MONTH(CURDATE()) AND YEAR(fecha) = YEAR(CURDATE())")->fetchColumn();

// Últimas 5 cotizaciones
$ultimas = $pdo->query("SELECT c.*, cl.nombre as cliente_nombre FROM cotizaciones c JOIN clientes cl ON c.cliente_id = cl.id ORDER BY c.fecha DESC LIMIT 5")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
    <title>Dashboard - Dulces Suspiros</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="assets/css/estilo.css">
</head>
<body>

<!-- Logo y menú hamburguesa (para escritorio) -->
<div class="container" style="display: flex; justify-content: space-between; align-items: center; padding-top: 0.8rem;">
    <div class="logo-temp">
        <i class="fas fa-cupcake"></i>
        <div>
            <span class="logo-texto">Dulces Suspiros</span>
            <small>Pastelería & Catering</small>
        </div>
    </div>
    <div class="hamburger-menu" id="hamburger">
        <i class="fas fa-bars"></i>
    </div>
</div>

<!-- Menú lateral (oculto por defecto) -->
<div id="sideMenu" class="side-menu" style="display: none; position: fixed; top:0; left:0; height:100%; width:250px; background:white; z-index:2000; box-shadow:2px 0 10px rgba(0,0,0,0.1); padding:2rem 1rem;">
    <i class="fas fa-times" id="closeMenu" style="float:right; font-size:1.5rem; cursor:pointer;"></i>
    <div style="clear:both"></div>
    <a href="dashboard.php"><i class="fas fa-chart-line"></i> Dashboard</a><br><br>
    <a href="clientes/"><i class="fas fa-users"></i> Clientes</a><br><br>
    <a href="productos/"><i class="fas fa-cake"></i> Productos</a><br><br>
    <a href="cotizaciones/"><i class="fas fa-file-invoice"></i> Cotizaciones</a><br><br>
    <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Salir</a>
</div>

<div class="container">
    <h2><i class="fas fa-chart-pie"></i> Panel de control</h2>
    <div class="row" style="justify-content: space-between;">
        <div class="metric-card"><i class="fas fa-user-friends"></i><span class="number"><?= $totalClientes ?></span>Clientes</div>
        <div class="metric-card"><i class="fas fa-cake"></i><span class="number"><?= $totalProductos ?></span>Productos</div>
        <div class="metric-card"><i class="fas fa-file-invoice-dollar"></i><span class="number"><?= $totalCotizaciones ?></span>Cotizaciones</div>
        <div class="metric-card"><i class="fas fa-calendar-week"></i><span class="number"><?= $cotizacionesMes ?></span>Este mes</div>
    </div>

    <h2><i class="fas fa-clock"></i> Últimas cotizaciones</h2>
    <div class="table-responsive">
        <table>
            <thead><tr><th>Folio</th><th>Cliente</th><th>Fecha</th><th>Total</th><th>Estado</th><th></th></tr></thead>
            <tbody>
            <?php foreach ($ultimas as $c): ?>
                <tr>
                    <td data-label="Folio"><?= $c['folio'] ?></td>
                    <td data-label="Cliente"><?= htmlspecialchars($c['cliente_nombre']) ?></td>
                    <td data-label="Fecha"><?= date('d/m/Y', strtotime($c['fecha'])) ?></td>
                    <td data-label="Total">$<?= number_format($c['total'], 2) ?></td>
                    <td data-label="Estado"><span style="background:<?= estadoColor($c['estado']) ?>; padding:0.2rem 0.8rem; border-radius:2rem;"><?= $c['estado'] ?></span></td>
                    <td data-label="Acciones"><a href="cotizaciones/ver.php?id=<?= $c['id'] ?>" class="btn btn-outline btn-sm"><i class="fas fa-eye"></i></a></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Navegación inferior móvil -->
<div class="bottom-nav">
    <a href="dashboard.php" class="active"><i class="fas fa-chart-line"></i><span>Inicio</span></a>
    <a href="clientes/"><i class="fas fa-users"></i><span>Clientes</span></a>
    <a href="productos/"><i class="fas fa-cake"></i><span>Productos</span></a>
    <a href="cotizaciones/"><i class="fas fa-file-invoice"></i><span>Cotis</span></a>
    <a href="logout.php"><i class="fas fa-sign-out-alt"></i><span>Salir</span></a>
</div>

<script>
    document.getElementById('hamburger')?.addEventListener('click', () => {
        document.getElementById('sideMenu').style.display = 'block';
    });
    document.getElementById('closeMenu')?.addEventListener('click', () => {
        document.getElementById('sideMenu').style.display = 'none';
    });
</script>
</body>
</html>
<?php
function estadoColor($estado) {
    return match($estado) {
        'Pendiente' => '#F4A2B6',
        'Aprobada' => '#AEE2CF',
        'Cancelada' => '#d9b4a6',
        default => '#ccc'
    };
}
?>