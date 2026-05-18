<?php
session_start();
if (!isset($_SESSION['user_id'])) exit(json_encode(['error'=>'no auth']));
require_once 'config/db.php';
$nombre = $_POST['nombre'] ?? '';
$descripcion = $_POST['descripcion'] ?? '';
$precio = floatval($_POST['precio_venta'] ?? 0);
if (!$nombre || $precio<=0) exit(json_encode(['error'=>'datos inválidos']));
$stmt = $pdo->prepare("INSERT INTO productos (nombre, descripcion, precio_venta) VALUES (?,?,?)");
$stmt->execute([$nombre, $descripcion, $precio]);
echo json_encode(['id'=>$pdo->lastInsertId(), 'nombre'=>$nombre, 'precio_venta'=>$precio]);