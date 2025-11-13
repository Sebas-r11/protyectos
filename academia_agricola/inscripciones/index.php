<?php
session_start();
if (!isset($_SESSION['usuario_id'])) {
    header('Location: ../login.php');
    exit;
}
require_once("../config/db.php");

$result = $conn->query("SELECT i.*, u.nombre, c.titulo FROM inscripciones i JOIN usuarios u ON i.usuario_id=u.id JOIN cursos c ON i.curso_id=c.id ORDER BY i.id DESC");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Inscripciones</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container">
    <h2 class="mt-4">📝 Gestión de Inscripciones</h2>
    
    <table class="table table-striped">
        <tr>
            <th>ID</th>
            <th>Estudiante</th>
            <th>Curso</th>
            <th>Progreso</th>
            <th>Calificación</th>
            <th>Fecha Inscripción</th>
            <th>Acciones</th>
        </tr>
        <?php while($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?= $row['id'] ?></td>
            <td><?= $row['nombre'] ?></td>
            <td><?= $row['titulo'] ?></td>
            <td>
                <div class="progress">
                    <div class="progress-bar bg-success" style="width:<?= $row['progreso'] ?>%"><?= $row['progreso'] ?>%</div>
                </div>
            </td>
            <td><?= $row['calificacion'] ?? '<span class="text-muted">Pendiente</span>' ?></td>
            <td><?= $row['fecha_inscripcion'] ?></td>
            <td>
                <a href="ver.php?id=<?= $row['id'] ?>" class="btn btn-info btn-sm">Ver</a>
                <a href="actualizar_progreso.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm">Actualizar</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
    
    <a href="../index.php" class="btn btn-dark">Volver</a>
    <a href="crear.php" class="btn btn-success">Nueva Inscripción</a>
</body>
</html>
