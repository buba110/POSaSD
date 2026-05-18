<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit;
}
require_once '../config/db.php';

$id = $_GET['id'] ?? 0;
$stmt = $pdo->prepare("UPDATE cotizaciones SET estado='Cancelada' WHERE id=? AND estado IN ('Pendiente','Aprobada')");
$stmt->execute([$id]);
header("Location: ver.php?id=$id");
exit;