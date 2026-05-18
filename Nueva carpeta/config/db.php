<?php
session_start();

$host = 'localhost'; // Normalmente en hosting compartido es localhost
$dbname = 'if0_41586893_dulces_suspiros_cotizador';
$user = 'if0_41586893';
$pass = 'Sd92020341';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    die("Error de conexión a la base de datos: " . $e->getMessage());
}
?>