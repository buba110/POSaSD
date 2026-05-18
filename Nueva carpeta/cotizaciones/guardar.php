<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit;
}
require_once '../config/db.php';

$cliente_id = $_POST['cliente_id'] ?? 0;
$iva_global = floatval($_POST['iva_global'] ?? 16);
$tipo_cambio = floatval($_POST['tipo_cambio'] ?? 20);
$observaciones = $_POST['observaciones'] ?? '';
$productos_json = $_POST['productos_json'] ?? '[]';
$productos = json_decode($productos_json, true);

if (!$cliente_id || empty($productos)) {
    header("Location: nueva.php?error=1");
    exit;
}

// Generar folio
$folio = 'COT-' . date('Ymd') . '-' . rand(100, 999);
$pdo->beginTransaction();
try {
    // Insertar cabecera
    $stmt = $pdo->prepare("INSERT INTO cotizaciones (folio, cliente_id, fecha, iva_global, tipo_cambio, observaciones, estado, total) VALUES (?, ?, NOW(), ?, ?, ?, 'Pendiente', 0)");
    $stmt->execute([$folio, $cliente_id, $iva_global, $tipo_cambio, $observaciones]);
    $cotizacion_id = $pdo->lastInsertId();
    
    $subtotal = 0;
    // Insertar detalles
    $stmtDet = $pdo->prepare("INSERT INTO cotizacion_detalle (cotizacion_id, producto_id, producto, cantidad, precio) VALUES (?, ?, ?, ?, ?)");
    foreach ($productos as $p) {
        $producto_id = $p['id'];
        $nombre = $p['nombre'];
        $cantidad = floatval($p['cantidad']);
        $precio = round(floatval($p['precio']), 2);
        $subtotal += $precio * $cantidad;
        $stmtDet->execute([$cotizacion_id, $producto_id, $nombre, $cantidad, $precio]);
    }
    $iva_monto = $subtotal * ($iva_global / 100);
    $total = $subtotal + $iva_monto;
    $total = round($total, 2);
    // Actualizar total
    $stmtUp = $pdo->prepare("UPDATE cotizaciones SET total = ? WHERE id = ?");
    $stmtUp->execute([$total, $cotizacion_id]);
    
    $pdo->commit();
    header("Location: ver.php?id=$cotizacion_id");
    exit;
} catch (Exception $e) {
    $pdo->rollBack();
    header("Location: nueva.php?error=1");
    exit;
}