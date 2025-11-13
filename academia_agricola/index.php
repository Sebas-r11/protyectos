<?php
session_start();
if (!isset($_SESSION['usuario_id'])) {
    header('Location: login.php');
    exit;
}
require_once("config/db.php");

// Estadísticas
$total_cursos = $conn->query("SELECT COUNT(*) as total FROM cursos WHERE activo=1")->fetch_assoc()['total'];
$total_estudiantes = $conn->query("SELECT COUNT(*) as total FROM usuarios")->fetch_assoc()['total'];
$total_inscripciones = $conn->query("SELECT COUNT(*) as total FROM inscripciones")->fetch_assoc()['total'];
$total_certificados = $conn->query("SELECT COUNT(*) as total FROM certificados")->fetch_assoc()['total'];

// Cursos recientes
$cursos_recientes = $conn->query("SELECT * FROM cursos WHERE activo=1 ORDER BY fecha_creacion DESC LIMIT 5");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard - Academia Agrícola</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-success">
        <div class="container-fluid">
            <a class="navbar-brand" href="index.php">🌾 Academia Agrícola</a>
            <div class="navbar-nav ms-auto">
                <span class="navbar-text text-white me-3"><?= $_SESSION['usuario_nombre'] ?></span>
                <a href="logout.php" class="btn btn-light btn-sm">Salir</a>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <h2>Panel Principal</h2>
        
        <div class="row mt-4">
            <div class="col-md-3">
                <div class="card bg-primary text-white">
                    <div class="card-body">
                        <h3><?= $total_cursos ?></h3>
                        <p>Cursos Disponibles</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-success text-white">
                    <div class="card-body">
                        <h3><?= $total_estudiantes ?></h3>
                        <p>Estudiantes</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-warning text-white">
                    <div class="card-body">
                        <h3><?= $total_inscripciones ?></h3>
                        <p>Inscripciones</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-info text-white">
                    <div class="card-body">
                        <h3><?= $total_certificados ?></h3>
                        <p>Certificados Emitidos</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="row mt-5">
            <div class="col-md-12">
                <h4>Módulos del Sistema</h4>
                <div class="list-group">
                    <a href="usuarios/index.php" class="list-group-item list-group-item-action">
                        <h5>👥 Gestión de Usuarios</h5>
                        <p class="mb-0">Registro, perfiles, búsqueda por departamento/tipo agricultor</p>
                    </a>
                    <a href="cursos/index.php" class="list-group-item list-group-item-action">
                        <h5>📚 Gestión de Cursos</h5>
                        <p class="mb-0">CRUD de cursos, categorización, búsqueda y filtrado</p>
                    </a>
                    <a href="inscripciones/index.php" class="list-group-item list-group-item-action">
                        <h5>✍️ Inscripciones y Progreso</h5>
                        <p class="mb-0">Inscripciones, seguimiento de progreso, calificaciones</p>
                    </a>
                    <a href="modulos/index.php" class="list-group-item list-group-item-action">
                        <h5>📖 Módulos y Lecciones</h5>
                        <p class="mb-0">Organización de contenido por módulos y lecciones</p>
                    </a>
                    <a href="evaluaciones/index.php" class="list-group-item list-group-item-action">
                        <h5>📝 Evaluaciones</h5>
                        <p class="mb-0">Crear evaluaciones, preguntas, calificaciones automáticas</p>
                    </a>
                    <a href="certificados/index.php" class="list-group-item list-group-item-action">
                        <h5>🎓 Certificados Digitales</h5>
                        <p class="mb-0">Generación y descarga de certificados PDF</p>
                    </a>
                    <a href="notificaciones/index.php" class="list-group-item list-group-item-action">
                        <h5>🔔 Notificaciones</h5>
                        <p class="mb-0">Sistema de notificaciones internas</p>
                    </a>
                    <a href="foros/index.php" class="list-group-item list-group-item-action">
                        <h5>💬 Foros de Discusión</h5>
                        <p class="mb-0">Comunidad por curso, hilos y respuestas</p>
                    </a>
                    <a href="busqueda/index.php" class="list-group-item list-group-item-action">
                        <h5>🔍 Búsqueda Avanzada</h5>
                        <p class="mb-0">Buscar cursos, usuarios, filtros por categoría/nivel/ubicación</p>
                    </a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
