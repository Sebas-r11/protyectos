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
    <title>Recomendaciones</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container">
    <h2 class="mt-4">Recomendaciones</h2>
    <p>Aquí se mostrarán las recomendaciones personalizadas.</p>
    <a href="../index.php">Volver al dashboard</a>
</body>
</html>
