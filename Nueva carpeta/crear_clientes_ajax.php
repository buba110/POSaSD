<?php
session_start();
if (!isset($_SESSION['user_id'])) exit(json_encode(['error'=>'no auth']));
require_once 'config/db.php';
$nombre = $_POST['nombre'] ?? '';
$email = $_POST['email'] ?? '';
$telefono = $_POST['telefono'] ?? '';
$direccion = $_POST['direccion'] ?? '';
if (!$nombre) exit(json_encode(['error'=>'nombre requerido']));
$stmt = $pdo->prepare("INSERT INTO clientes (nombre, email, telefono, direccion) VALUES (?,?,?,?)");
$stmt->execute([$nombre, $email, $telefono, $direccion]);
echo json_encode(['id'=>$pdo->lastInsertId(), 'nombre'=>$nombre]);