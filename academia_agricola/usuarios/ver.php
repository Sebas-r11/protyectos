<?php
session_start();
if (!isset($_SESSION['usuario_id'])) {
    header('Location: ../login.php');
    exit;
}
require_once("../config/db.php");

$id = $_GET['id'];
$result = $conn->query("SELECT * FROM usuarios WHERE id=$id");
$row = $result->fetch_assoc();

$inscripciones = $conn->query("SELECT i.*, c.titulo FROM inscripciones i JOIN cursos c ON i.curso_id=c.id WHERE i.usuario_id=$id");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Ver Usuario</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container">
    <h2 class="mt-4">Perfil de Agricultor</h2>
    
    <div class="card">
        <div class="card-body">
            <h4><?= $row['nombre'] ?></h4>
            <p><strong>Email:</strong> <?= $row['email'] ?></p>
            <p><strong>Teléfono:</strong> <?= $row['telefono'] ?></p>
            <p><strong>Ubicación:</strong> <?= $row['municipio'] ?>, <?= $row['departamento'] ?></p>
            <p><strong>Tipo:</strong> <span class="badge bg-info"><?= ucfirst($row['tipo_agricultor']) ?></span></p>
            <p><small class="text-muted">Registrado el <?= $row['fecha_registro'] ?></small></p>
        </div>
    </div>
    
    <h4 class="mt-4">Cursos Inscritos</h4>
    <table class="table table-striped">
        <tr>
            <th>Curso</th>
            <th>Progreso</th>
            <th>Calificación</th>
            <th>Fecha Inscripción</th>
        </tr>
        <?php while($insc = $inscripciones->fetch_assoc()): ?>
        <tr>
            <td><?= $insc['titulo'] ?></td>
            <td>
                <div class="progress">
                    <div class="progress-bar" style="width:<?= $insc['progreso'] ?>%"><?= $insc['progreso'] ?>%</div>
                </div>
            </td>
            <td><?= $insc['calificacion'] ?? 'Pendiente' ?></td>
            <td><?= $insc['fecha_inscripcion'] ?></td>
        </tr>
        <?php endwhile; ?>
    </table>
    
    <a href="index.php" class="btn btn-dark">Volver</a>
    <a href="editar.php?id=<?= $row['id'] ?>" class="btn btn-primary">Editar</a>
</body>
</html>
