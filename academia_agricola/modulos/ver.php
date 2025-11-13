<?php
session_start();
if (!isset($_SESSION['usuario_id'])) {
    header('Location: ../login.php');
    exit;
}
require_once("../config/db.php");

$id = $_GET['id'];
$result = $conn->query("SELECT m.*, c.titulo as curso FROM modulos m JOIN cursos c ON m.curso_id=c.id WHERE m.id=$id");
$row = $result->fetch_assoc();

$lecciones = $conn->query("SELECT * FROM lecciones WHERE modulo_id=$id ORDER BY orden");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Ver Módulo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container">
    <h2 class="mt-4"><?= $row['titulo'] ?></h2>
    
    <div class="card mb-4">
        <div class="card-body">
            <p><strong>Curso:</strong> <?= $row['curso'] ?></p>
            <p><strong>Orden:</strong> Módulo <?= $row['orden'] ?></p>
            <p><?= $row['descripcion'] ?></p>
        </div>
    </div>
    
    <h4>Lecciones del Módulo</h4>
    <table class="table table-striped">
        <tr>
            <th>Orden</th>
            <th>Título</th>
            <th>Tipo</th>
            <th>Duración (min)</th>
            <th>Acciones</th>
        </tr>
        <?php while($lec = $lecciones->fetch_assoc()): ?>
        <tr>
            <td><?= $lec['orden'] ?></td>
            <td><?= $lec['titulo'] ?></td>
            <td>
                <?php
                $badges = ['video'=>'bg-danger', 'texto'=>'bg-primary', 'audio'=>'bg-warning', 'interactivo'=>'bg-success'];
                ?>
                <span class="badge <?= $badges[$lec['tipo']] ?>"><?= ucfirst($lec['tipo']) ?></span>
            </td>
            <td><?= $lec['duracion'] ?></td>
            <td><a href="../lecciones/ver.php?id=<?= $lec['id'] ?>" class="btn btn-sm btn-info">Ver</a></td>
        </tr>
        <?php endwhile; ?>
    </table>
    
    <a href="index.php" class="btn btn-dark">Volver</a>
    <a href="editar.php?id=<?= $row['id'] ?>" class="btn btn-primary">Editar</a>
    <a href="../lecciones/crear.php?modulo_id=<?= $row['id'] ?>" class="btn btn-success">Agregar Lección</a>
</body>
</html>
