<?php
session_start();
if (!isset($_SESSION['user_id'])) exit(json_encode([]));
require_once 'config/db.php';
$term = $_GET['term'] ?? '';
if (strlen($term) < 2) exit(json_encode([]));
$stmt = $pdo->prepare("SELECT id, nombre, email, telefono FROM clientes WHERE nombre LIKE ? OR email LIKE ? LIMIT 10");
$stmt->execute(["%$term%", "%$term%"]);
echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));