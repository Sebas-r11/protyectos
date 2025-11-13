<?php
session_start();
if (!isset($_SESSION['usuario_id'])) {
    header('Location: ../login.php');
    exit;
}
require_once("../config/db.php");

$result = $conn->query("SELECT e.*, c.titulo as curso FROM evaluaciones e JOIN cursos c ON e.curso_id=c.id ORDER BY e.id DESC");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Evaluaciones</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container">
    <h2 class="mt-4">✅ Gestión de Evaluaciones</h2>
    
    <table class="table table-striped">
        <tr>
            <th>ID</th>
            <th>Curso</th>
            <th>Título Evaluación</th>
            <th>Tiempo Límite</th>
            <th>Intentos Máx</th>
            <th>Nota Mínima</th>
            <th>Acciones</th>
        </tr>
        <?php while($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?= $row['id'] ?></td>
            <td><?= $row['curso'] ?></td>
            <td><?= $row['titulo'] ?></td>
            <td><?= $row['tiempo_limite'] ?> min</td>
            <td><?= $row['intentos_max'] ?></td>
            <td><?= $row['nota_minima'] ?>%</td>
            <td>
                <a href="ver.php?id=<?= $row['id'] ?>" class="btn btn-info btn-sm">Ver</a>
                <a href="editar.php?id=<?= $row['id'] ?>" class="btn btn-primary btn-sm">Editar</a>
                <a href="preguntas.php?evaluacion_id=<?= $row['id'] ?>" class="btn btn-warning btn-sm">Preguntas</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
    
    <a href="../index.php" class="btn btn-dark">Volver</a>
    <a href="crear.php" class="btn btn-success">Nueva Evaluación</a>
</body>
</html>
