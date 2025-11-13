<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header('Location: login.php');
    exit;
}
require_once("config/db.php");

// Consultas para estadísticas
$sql_cursos = "SELECT COUNT(*) as total FROM cursos";
$result_cursos = $conn->query($sql_cursos);
$total_cursos = $result_cursos->fetch_assoc()['total'];

$sql_lecciones = "SELECT COUNT(*) as total FROM lecciones";
$result_lecciones = $conn->query($sql_lecciones);
$total_lecciones = $result_lecciones->fetch_assoc()['total'];

$sql_evaluaciones = "SELECT COUNT(*) as total FROM evaluaciones";
$result_evaluaciones = $conn->query($sql_evaluaciones);
$total_evaluaciones = $result_evaluaciones->fetch_assoc()['total'];

$sql_inscripciones = "SELECT COUNT(*) as total FROM inscripciones";
$result_inscripciones = $conn->query($sql_inscripciones);
$total_inscripciones = $result_inscripciones->fetch_assoc()['total'];

$conn->close();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Plataforma Educativa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container-fluid">
            <a class="navbar-brand" href="index.php">Plataforma Educativa</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav">
                    <li class="nav-item"><a class="nav-link" href="cursos/index.php">Cursos</a></li>
                    <li class="nav-item"><a class="nav-link" href="lecciones/index.php">Lecciones</a></li>
                    <li class="nav-item"><a class="nav-link" href="evaluaciones/index.php">Evaluaciones</a></li>
                    <li class="nav-item"><a class="nav-link" href="inscripciones/index.php">Inscripciones</a></li>
                    <li class="nav-item"><a class="nav-link" href="certificados/index.php">Certificados</a></li>
                    <li class="nav-item"><a class="nav-link" href="multimedia/index.php">Multimedia</a></li>
                    <li class="nav-item"><a class="nav-link" href="notificaciones/index.php">Notificaciones</a></li>
                    <li class="nav-item"><a class="nav-link" href="recomendaciones/index.php">Recomendaciones</a></li>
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
        <h1 class="mt-4">Bienvenido a la Plataforma Educativa Agrícola</h1>
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="card text-bg-success mb-3">
                    <div class="card-header">Cursos</div>
                    <div class="card-body">
                        <h4 class="card-title"><?= $total_cursos ?></h4>
                        <p class="card-text">Disponibles</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-bg-warning mb-3">
                    <div class="card-header">Lecciones</div>
                    <div class="card-body">
                        <h4 class="card-title"><?= $total_lecciones ?></h4>
                        <p class="card-text">Publicadas</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-bg-info mb-3">
                    <div class="card-header">Evaluaciones</div>
                    <div class="card-body">
                        <h4 class="card-title"><?= $total_evaluaciones ?></h4>
                        <p class="card-text">Activas</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-bg-primary mb-3">
                    <div class="card-header">Inscripciones</div>
                    <div class="card-body">
                        <h4 class="card-title"><?= $total_inscripciones ?></h4>
                        <p class="card-text">Realizadas</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="mb-3">
            <a href="cursos/index.php" class="btn btn-success">Cursos</a>
            <a href="lecciones/index.php" class="btn btn-warning">Lecciones</a>
            <a href="evaluaciones/index.php" class="btn btn-info">Evaluaciones</a>
            <a href="inscripciones/index.php" class="btn btn-primary">Inscripciones</a>
            <a href="certificados/index.php" class="btn btn-dark">Certificados</a>
            <a href="multimedia/index.php" class="btn btn-secondary">Multimedia</a>
            <a href="reportes/index.php" class="btn btn-outline-info">Reportes</a>
            <a href="logout.php" class="btn btn-danger">Cerrar sesión</a>
        </div>
    </div>
</body>
</html>
