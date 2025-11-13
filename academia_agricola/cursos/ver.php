<?php
session_start();
if (!isset($_SESSION['usuario_id'])) {
    header('Location: ../login.php');
    exit;
}
require_once("../config/db.php");

$id = $_GET['id'];
$result = $conn->query("SELECT * FROM cursos WHERE id=$id");
$row = $result->fetch_assoc();

$modulos = $conn->query("SELECT * FROM modulos WHERE curso_id=$id ORDER BY orden");
$inscritos = $conn->query("SELECT COUNT(*) as total FROM inscripciones WHERE curso_id=$id")->fetch_assoc();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Ver Curso</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container">
    <h2 class="mt-4"><?= $row['titulo'] ?></h2>
    
    <div class="card mb-4">
        <div class="card-body">
            <p><?= $row['descripcion'] ?></p>
            <hr>
            <div class="row">
                <div class="col-md-3">
                    <strong>Categoría:</strong> <?= ucfirst($row['categoria']) ?>
                </div>
                <div class="col-md-3">
                    <strong>Nivel:</strong> <?= ucfirst($row['nivel']) ?>
                </div>
                <div class="col-md-3">
                    <strong>Duración:</strong> <?= $row['duracion'] ?> horas
                </div>
                <div class="col-md-3">
                    <strong>Precio:</strong> $<?= number_format($row['precio']) ?>
                </div>
            </div>
            <hr>
            <p><strong>Instructor:</strong> <?= $row['instructor'] ?></p>
            <p><strong>Estudiantes inscritos:</strong> <?= $inscritos['total'] ?></p>
            <p><small class="text-muted">Creado el <?= $row['fecha_creacion'] ?></small></p>
        </div>
    </div>
    
    <h4>Módulos del Curso</h4>
    <table class="table table-striped">
        <tr>
            <th>Orden</th>
            <th>Título</th>
            <th>Descripción</th>
            <th>Acciones</th>
        </tr>
        <?php while($mod = $modulos->fetch_assoc()): ?>
        <tr>
            <td><?= $mod['orden'] ?></td>
            <td><?= $mod['titulo'] ?></td>
            <td><?= $mod['descripcion'] ?></td>
            <td><a href="../modulos/ver.php?id=<?= $mod['id'] ?>" class="btn btn-sm btn-info">Ver</a></td>
        </tr>
        <?php endwhile; ?>
    </table>
    
    <a href="index.php" class="btn btn-dark">Volver</a>
    <a href="editar.php?id=<?= $row['id'] ?>" class="btn btn-primary">Editar</a>
    <a href="../modulos/crear.php?curso_id=<?= $row['id'] ?>" class="btn btn-success">Agregar Módulo</a>
</body>
</html>
