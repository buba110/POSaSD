<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit;
}
require_once '../config/db.php';

$id = $_GET['id'] ?? 0;
$stmt = $pdo->prepare("SELECT c.*, cl.nombre as cliente_nombre, cl.email, cl.telefono, cl.direccion FROM cotizaciones c JOIN clientes cl ON c.cliente_id = cl.id WHERE c.id = ?");
$stmt->execute([$id]);
$c = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$c) die("Cotización no encontrada");

$detalles = $pdo->prepare("SELECT * FROM cotizacion_detalle WHERE cotizacion_id = ?");
$detalles->execute([$id]);
$detalles = $detalles->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Imprimir Cotización <?= $c['folio'] ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        * { margin:0; padding:0; box-sizing:border-box; }
        body {
            font-family: 'Quicksand', 'Segoe UI', sans-serif;
            background: white;
            padding: 2rem;
            color: #5A3A31;
        }
        @media print {
            body { padding: 0; }
            .no-print { display: none; }
            .print-container { box-shadow: none; margin:0; }
            .btn-print { display: none; }
        }
        .print-container {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            border-radius: 1.5rem;
            padding: 2rem;
            box-shadow: 0 8px 20px rgba(0,0,0,0.1);
        }
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 2px solid #F4A2B6;
            padding-bottom: 1rem;
            margin-bottom: 1.5rem;
        }
        .logo-area i { font-size: 2.5rem; color: #F4A2B6; }
        .logo-area h1 { font-family: 'Dancing Script', cursive; color: #F4A2B6; margin:0; }
        .folio { text-align: right; }
        .info-cliente, .info-empresa { margin: 1rem 0; }
        table { width:100%; border-collapse: collapse; margin:1rem 0; }
        th, td { border-bottom: 1px solid #f0e0da; padding: 0.6rem; text-align: left; }
        th { background: #FDF8F5; color: #F4A2B6; }
        .totales { text-align: right; margin-top: 1rem; }
        .firma { margin-top: 2rem; display: flex; justify-content: space-between; }
        .footer { margin-top: 2rem; text-align: center; font-size: 0.8rem; color: #7a5449; border-top: 1px solid #f0e0da; padding-top: 1rem; }
        button { background: #F4A2B6; border: none; padding: 0.5rem 1rem; border-radius: 2rem; cursor: pointer; margin-bottom: 1rem; }
    </style>
</head>
<body>
<div class="print-container">
    <button class="btn-print no-print" onclick="window.print();"><i class="fas fa-print"></i> Imprimir / PDF</button>
    <div class="header">
        <div class="logo-area">
            <i class="fas fa-cake-candles"></i>
            <h1>Dulces Suspiros</h1>
            <p>Pastelería & Catering</p>
        </div>
        <div class="folio">
            <p><strong>Cotización:</strong> <?= $c['folio'] ?></p>
            <p><strong>Fecha:</strong> <?= date('d/m/Y', strtotime($c['fecha'])) ?></p>
            <p><strong>Estado:</strong> <?= $c['estado'] ?></p>
        </div>
    </div>
    <div class="info-empresa">
        <p>🌐 Sucursales: Centro, Norte, Sur</p>
        <p>📞 Tel: (123) 456-7890 | ✉️ hola@dulcessuspiros.com</p>
        <p>🏦 Banco: XYZ • Cuenta: 1234 5678 9012</p>
    </div>
    <div class="info-cliente">
        <h3>Cliente:</h3>
        <p><strong><?= htmlspecialchars($c['cliente_nombre']) ?></strong><br>
        <?= nl2br(htmlspecialchars($c['direccion'])) ?><br>
        Tel: <?= htmlspecialchars($c['telefono']) ?> | Email: <?= htmlspecialchars($c['email']) ?></p>
    </div>
    <h3>Detalle de productos</h3>
    <table>
        <thead><tr><th>Producto</th><th>Cant.</th><th>Precio</th><th>Subtotal</th></tr></thead>
        <tbody>
        <?php $sub=0; foreach($detalles as $d): $subtotalItem = $d['cantidad'] * $d['precio']; $sub += $subtotalItem; ?>
            <tr>
                <td><?= htmlspecialchars($d['producto']) ?></td>
                <td><?= $d['cantidad'] ?></td>
                <td>$<?= number_format($d['precio'],2) ?></td>
                <td>$<?= number_format($subtotalItem,2) ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    <div class="totales">
        <p>Subtotal: $<?= number_format($sub,2) ?></p>
        <p>IVA (<?= $c['iva_global'] ?>%): $<?= number_format($sub * $c['iva_global']/100,2) ?></p>
        <p><strong>Total: $<?= number_format($c['total'],2) ?></strong></p>
        <p><em>Tipo de cambio: $<?= number_format($c['tipo_cambio'],2) ?> MXN por USD</em></p>
    </div>
    <?php if($c['observaciones']): ?>
        <div><strong>Observaciones:</strong><br><?= nl2br(htmlspecialchars($c['observaciones'])) ?></div>
    <?php endif; ?>
    <div class="firma">
        <div>_________________________<br>Cliente / Conformidad</div>
        <div>_________________________<br>Dulces Suspiros</div>
    </div>
    <div class="footer">
        <p>✨ "El suspiro que se queda" ✨</p>
        <p>Gracias por confiar en nosotros</p>
    </div>
</div>
</body>
</html>