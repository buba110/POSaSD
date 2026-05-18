<?php
require_once '../config/db.php';
if (!isset($_SESSION['user_id'])) { header('Location: ../login.php'); exit; }
$mensaje = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = trim($_POST['nombre']);
    $empresa = trim($_POST['empresa']);
    $telefono = trim($_POST['telefono']);
    $correo = trim($_POST['correo']);
    $direccion = trim($_POST['direccion']);
    $rfc = trim($_POST['rfc']);
    $stmt = $conexion->prepare("INSERT INTO clientes (nombre, empresa, telefono, correo, direccion, rfc) VALUES (?,?,?,?,?,?)");
    $stmt->bind_param("ssssss", $nombre, $empresa, $telefono, $correo, $direccion, $rfc);
    if ($stmt->execute()) {
        $mensaje = '<div class="alert alert-success">Cliente guardado</div>';
    } else {
        $mensaje = '<div class="alert alert-danger">Error: '.$conexion->error.'</div>';
    }
}
?>
<!DOCTYPE html>
<html>
<head><title>Nuevo cliente</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body>
<div class="container mt-4">
    <h2>Nuevo cliente</h2>
    <?= $mensaje ?>
    <form method="POST">
        <div class="mb-2"><label>Nombre*</label><input type="text" name="nombre" class="form-control" required></div>
        <div class="mb-2"><label>Empresa</label><input type="text" name="empresa" class="form-control"></div>
        <div class="mb-2"><label>Teléfono</label><input type="text" name="telefono" class="form-control"></div>
        <div class="mb-2"><label>Correo</label><input type="email" name="correo" class="form-control"></div>
        <div class="mb-2"><label>Dirección</label><textarea name="direccion" class="form-control"></textarea></div>
        <div class="mb-2"><label>RFC</label><input type="text" name="rfc" class="form-control"></div>
        <button type="submit" class="btn btn-primary">Guardar</button>
        <a href="index.php" class="btn btn-secondary">Cancelar</a>
    </form>
</div>
</body>
</html>