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
    <title>Notificaciones</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container">
        <h2 class="mt-4">Notificaciones</h2>
        <div class="row mb-4">
            <div class="col-md-6">
                <div class="card text-bg-warning mb-3">
                    <div class="card-header">Total Notificaciones</div>
                    <div class="card-body">
                        <h4 class="card-title">--</h4>
                        <p class="card-text">Enviadas</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card text-bg-info mb-3">
                    <div class="card-header">Pendientes</div>
                    <div class="card-body">
                        <h4 class="card-title">--</h4>
                        <p class="card-text">Por enviar</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="mb-3">
            <a href="crear.php" class="btn btn-success">Crear notificación</a>
            <a href="index.php" class="btn btn-info">Ver notificaciones</a>
            <a href="editar.php" class="btn btn-warning">Editar notificación</a>
            <a href="eliminar.php" class="btn btn-danger">Eliminar notificación</a>
            <a href="../index.php" class="btn btn-secondary">Volver al dashboard</a>
        </div>
</body>
</html>
