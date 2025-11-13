<?php
session_start();
if (!isset($_SESSION['usuario_id'])) {
    header('Location: ../login.php');
    exit;
}
require_once("../config/db.php");

$id = $_GET['id'];
$result = $conn->query("SELECT f.*, u.nombre, c.titulo as curso FROM foros f JOIN usuarios u ON f.usuario_id=u.id JOIN cursos c ON f.curso_id=c.id WHERE f.id=$id");
$hilo = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Ver Hilo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container">
    <h2 class="mt-4"><?= $hilo['titulo'] ?></h2>
    
    <div class="card mb-4">
        <div class="card-header">
            <strong><?= $hilo['nombre'] ?></strong> en <span class="badge bg-info"><?= $hilo['curso'] ?></span>
            <span class="float-end text-muted"><?= $hilo['fecha_publicacion'] ?></span>
        </div>
        <div class="card-body">
            <?= nl2br($hilo['mensaje']) ?>
        </div>
    </div>
    
    <div class="alert alert-secondary">
        <p class="mb-0">💡 <em>Este es un foro simple. Las respuestas se pueden implementar creando una tabla adicional "respuestas_foros" si se requiere funcionalidad completa.</em></p>
    </div>
    
    <a href="index.php" class="btn btn-dark">Volver a Foros</a>
</body>
</html>
