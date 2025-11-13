<?php
session_start();
if (!isset($_SESSION['usuario_id'])) {
    header('Location: ../login.php');
    exit;
}
require_once("../config/db.php");

$id = $_GET['id'];
$result = $conn->query("SELECT l.*, m.titulo as modulo, c.titulo as curso FROM lecciones l JOIN modulos m ON l.modulo_id=m.id JOIN cursos c ON m.curso_id=c.id WHERE l.id=$id");
$row = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Ver Lección</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container">
    <h2 class="mt-4"><?= $row['titulo'] ?></h2>
    
    <div class="card mb-4">
        <div class="card-body">
            <p><strong>Curso:</strong> <?= $row['curso'] ?></p>
            <p><strong>Módulo:</strong> <?= $row['modulo'] ?></p>
            <p><strong>Lección:</strong> <?= $row['orden'] ?></p>
            <p>
                <?php
                $badges = ['video'=>'bg-danger', 'texto'=>'bg-primary', 'audio'=>'bg-warning', 'interactivo'=>'bg-success'];
                ?>
                <strong>Tipo:</strong> <span class="badge <?= $badges[$row['tipo']] ?>"><?= ucfirst($row['tipo']) ?></span>
            </p>
            <p><strong>Duración:</strong> <?= $row['duracion'] ?> minutos</p>
            <hr>
            
            <?php if ($row['tipo'] == 'video'): ?>
                <h5>📹 Video</h5>
                <div class="embed-responsive embed-responsive-16by9">
                    <iframe width="560" height="315" src="<?= $row['contenido'] ?>" frameborder="0" allowfullscreen></iframe>
                </div>
            <?php elseif ($row['tipo'] == 'audio'): ?>
                <h5>🎵 Audio</h5>
                <audio controls style="width:100%">
                    <source src="<?= $row['contenido'] ?>">
                </audio>
            <?php else: ?>
                <h5>📝 Contenido</h5>
                <div class="alert alert-light">
                    <?= nl2br($row['contenido']) ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
    
    <a href="index.php" class="btn btn-dark">Volver</a>
    <a href="editar.php?id=<?= $row['id'] ?>" class="btn btn-primary">Editar</a>
</body>
</html>
