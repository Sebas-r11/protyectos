<?php
session_start();
if (!isset($_SESSION['usuario_id'])) {
    header('Location: ../login.php');
    exit;
}
require_once("../config/db.php");

$id = $_GET['id'];
$result = $conn->query("SELECT e.*, c.titulo as curso FROM evaluaciones e JOIN cursos c ON e.curso_id=c.id WHERE e.id=$id");
$row = $result->fetch_assoc();

$preguntas = $conn->query("SELECT * FROM preguntas WHERE evaluacion_id=$id ORDER BY id");
$total_puntos = $conn->query("SELECT SUM(puntos) as total FROM preguntas WHERE evaluacion_id=$id")->fetch_assoc();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Ver Evaluación</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container">
    <h2 class="mt-4"><?= $row['titulo'] ?></h2>
    
    <div class="card mb-4">
        <div class="card-body">
            <h5>Curso: <?= $row['curso'] ?></h5>
            <hr>
            <div class="row">
                <div class="col-md-3">⏱️ <strong>Tiempo:</strong> <?= $row['tiempo_limite'] ?> min</div>
                <div class="col-md-3">🔄 <strong>Intentos:</strong> <?= $row['intentos_max'] ?></div>
                <div class="col-md-3">📊 <strong>Nota mínima:</strong> <?= $row['nota_minima'] ?>%</div>
                <div class="col-md-3">💯 <strong>Total puntos:</strong> <?= $total_puntos['total'] ?? 0 ?></div>
            </div>
        </div>
    </div>
    
    <h4>Preguntas (<?= $preguntas->num_rows ?>)</h4>
    <div class="list-group">
        <?php $num = 1; while($p = $preguntas->fetch_assoc()): ?>
        <div class="list-group-item">
            <h6><?= $num ?>. <?= $p['pregunta'] ?> <span class="badge bg-secondary"><?= $p['puntos'] ?> pts</span></h6>
            <p class="mb-1"><strong>Tipo:</strong> <?= ucfirst($p['tipo']) ?></p>
            <?php if ($p['tipo'] == 'multiple'): ?>
                <p class="mb-1"><strong>Opciones:</strong> <?= $p['opciones'] ?></p>
            <?php endif; ?>
            <p class="mb-0 text-success"><small>✓ Respuesta: <?= $p['respuesta_correcta'] ?></small></p>
        </div>
        <?php $num++; endwhile; ?>
    </div>
    
    <a href="index.php" class="btn btn-dark mt-3">Volver</a>
    <a href="editar.php?id=<?= $row['id'] ?>" class="btn btn-primary mt-3">Editar</a>
    <a href="preguntas.php?evaluacion_id=<?= $row['id'] ?>" class="btn btn-success mt-3">Gestionar Preguntas</a>
</body>
</html>
