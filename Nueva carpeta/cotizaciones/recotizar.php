<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit;
}
require_once '../config/db.php';

$id = $_GET['id'] ?? 0;
$stmt = $pdo->prepare("SELECT c.*, cl.nombre as cliente_nombre, cl.id as cliente_id FROM cotizaciones c JOIN clientes cl ON c.cliente_id = cl.id WHERE c.id = ?");
$stmt->execute([$id]);
$cotizacion = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$cotizacion) {
    header("Location: index.php");
    exit;
}
$detalles = $pdo->prepare("SELECT * FROM cotizacion_detalle WHERE cotizacion_id = ?");
$detalles->execute([$id]);
$detalles = $detalles->fetchAll(PDO::FETCH_ASSOC);

$items = array_map(function($d) {
    return [
        'id' => $d['producto_id'],
        'nombre' => $d['producto'],
        'cantidad' => $d['cantidad'],
        'precio' => floatval($d['precio'])
    ];
}, $detalles);

$_SESSION['recotizar_data'] = [
    'cliente_id' => $cotizacion['cliente_id'],
    'cliente_nombre' => $cotizacion['cliente_nombre'],
    'iva_global' => $cotizacion['iva_global'],
    'tipo_cambio' => $cotizacion['tipo_cambio'],
    'observaciones' => $cotizacion['observaciones'],
    'items' => $items
];
header("Location: nueva.php");
exit;