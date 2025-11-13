<?php
session_start();
if (!isset($_SESSION['usuario'])) { header('Location: ../login.php'); exit; }
// Simulación de notificación
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $mensaje = $_POST['mensaje'] ?? '';
    // Aquí podrías guardar en la base de datos si lo deseas
    header('Location: index.php'); exit;
}
?>
<!DOCTYPE html>
<html>
<head><title>Crear Notificación</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body class="container">
<h2 class="mt-4">Crear Notificación</h2>
<form method="POST" class="col-md-4">
    <div class="mb-2"><label>Mensaje:</label><input type="text" name="mensaje" required class="form-control"></div>
    <button type="submit" class="btn btn-success">Enviar</button>
</form>
<a href="index.php">Volver</a>
</body>
</html>
