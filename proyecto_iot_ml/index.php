<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header('Location: login.php');
    exit;
}
require_once("config/db.php");

// Consultas para estadísticas
$sql_sensores = "SELECT COUNT(*) as total FROM sensores";
$result_sensores = $conn->query($sql_sensores);
$total_sensores = $result_sensores->fetch_assoc()['total'];

$sql_alertas = "SELECT COUNT(*) as total FROM alertas";
$result_alertas = $conn->query($sql_alertas);
$total_alertas = $result_alertas->fetch_assoc()['total'];

$sql_prediccion = "SELECT COUNT(*) as total FROM prediccion";
$result_prediccion = $conn->query($sql_prediccion);
$total_prediccion = $result_prediccion->fetch_assoc()['total'];

$sql_notificaciones = "SELECT COUNT(*) as total FROM notificaciones";
$result_notificaciones = $conn->query($sql_notificaciones);
$total_notificaciones = $result_notificaciones->fetch_assoc()['total'];

$conn->close();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard IoT/ML</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="index.php">IoT/ML Platform</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav">
                    <li class="nav-item"><a class="nav-link" href="sensores/index.php">Sensores</a></li>
                    <li class="nav-item"><a class="nav-link" href="alertas/index.php">Alertas</a></li>
                    <li class="nav-item"><a class="nav-link" href="prediccion/index.php">Predicción</a></li>
                    <li class="nav-item"><a class="nav-link" href="notificaciones/index.php">Notificaciones</a></li>
                    <li class="nav-item"><a class="nav-link" href="reportes/index.php">Reportes</a></li>
                    <li class="nav-item"><a class="nav-link" href="usuarios/index.php">Usuarios</a></li>
                </ul>
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="logout.php">Cerrar sesión</a></li>
                </ul>
            </div>
        </div>
    </nav>
    <div class="container">
        <h1 class="mt-4">Dashboard IoT/ML</h1>
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="card text-bg-success mb-3">
                    <div class="card-header">Sensores</div>
                    <div class="card-body">
                        <h4 class="card-title"><?= $total_sensores ?></h4>
                        <p class="card-text">Registrados</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-bg-warning mb-3">
                    <div class="card-header">Alertas</div>
                    <div class="card-body">
                        <h4 class="card-title"><?= $total_alertas ?></h4>
                        <p class="card-text">Activas</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-bg-info mb-3">
                    <div class="card-header">Predicciones</div>
                    <div class="card-body">
                        <h4 class="card-title"><?= $total_prediccion ?></h4>
                        <p class="card-text">Generadas</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-bg-primary mb-3">
                    <div class="card-header">Notificaciones</div>
                    <div class="card-body">
                        <h4 class="card-title"><?= $total_notificaciones ?></h4>
                        <p class="card-text">Enviadas</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="mb-3">
            <a href="sensores/index.php" class="btn btn-success">Sensores</a>
            <a href="prediccion/index.php" class="btn btn-info">Predicción</a>
            <a href="alertas/index.php" class="btn btn-warning">Alertas</a>
            <a href="notificaciones/index.php" class="btn btn-primary">Notificaciones</a>
            <a href="reportes/index.php" class="btn btn-dark">Reportes</a>
            <a href="logout.php" class="btn btn-danger">Cerrar sesión</a>
        </div>
    </div>
</body>
</html>
