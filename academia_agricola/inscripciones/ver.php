<?php
session_start();
if (!isset($_SESSION['usuario_id'])) {
    header('Location: ../login.php');
    exit;
}
require_once("../config/db.php");

$id = $_GET['id'];
$result = $conn->query("SELECT i.*, u.nombre, u.email, c.titulo, c.descripcion FROM inscripciones i JOIN usuarios u ON i.usuario_id=u.id JOIN cursos c ON i.curso_id=c.id WHERE i.id=$id");
$row = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Ver Inscripción</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container">
    <h2 class="mt-4">Detalle de Inscripción</h2>
    
    <div class="card">
        <div class="card-body">
            <h4><?= $row['nombre'] ?></h4>
            <p><strong>Email:</strong> <?= $row['email'] ?></p>
            <hr>
            <h5>Curso: <?= $row['titulo'] ?></h5>
            <p><?= $row['descripcion'] ?></p>
            <hr>
            <p><strong>Fecha Inscripción:</strong> <?= $row['fecha_inscripcion'] ?></p>
            <p><strong>Progreso:</strong></p>
            <div class="progress mb-3">
                <div class="progress-bar bg-success" style="width:<?= $row['progreso'] ?>%"><?= $row['progreso'] ?>%</div>
            </div>
            <p><strong>Calificación:</strong> <?= $row['calificacion'] ?? '<span class="text-muted">Pendiente</span>' ?></p>
            <?php if ($row['fecha_finalizacion']): ?>
            <p><strong>Fecha Finalización:</strong> <?= $row['fecha_finalizacion'] ?></p>
            <?php endif; ?>
        </div>
    </div>
    
    <a href="index.php" class="btn btn-dark mt-3">Volver</a>
    <a href="actualizar_progreso.php?id=<?= $row['id'] ?>" class="btn btn-warning mt-3">Actualizar Progreso</a>
</body>
</html>
