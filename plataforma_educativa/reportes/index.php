<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header('Location: ../login.php');
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Reportes</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container">
    <h2 class="mt-4">Reportes y Estadísticas</h2>
    <p>Aquí se mostrarán los reportes y estadísticas de la plataforma educativa.</p>
    <a href="../index.php">Volver al dashboard</a>
</body>
</html>
