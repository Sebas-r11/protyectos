<?php
session_start();
if (!isset($_SESSION['usuario_id'])) {
    header('Location: ../login.php');
    exit;
}
require_once("../config/db.php");

$evaluacion_id = $_GET['evaluacion_id'];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $pregunta = $_POST['pregunta'];
    $tipo = $_POST['tipo'];
    $opciones = $_POST['opciones'] ?? '';
    $respuesta = $_POST['respuesta_correcta'];
    $puntos = $_POST['puntos'];
    
    $conn->query("INSERT INTO preguntas (evaluacion_id, pregunta, tipo, opciones, respuesta_correcta, puntos) VALUES ($evaluacion_id, '$pregunta', '$tipo', '$opciones', '$respuesta', $puntos)");
    header("Location: preguntas.php?evaluacion_id=$evaluacion_id");
    exit;
}

$eval = $conn->query("SELECT e.*, c.titulo as curso FROM evaluaciones e JOIN cursos c ON e.curso_id=c.id WHERE e.id=$evaluacion_id")->fetch_assoc();
$preguntas = $conn->query("SELECT * FROM preguntas WHERE evaluacion_id=$evaluacion_id ORDER BY id");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Gestionar Preguntas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container">
    <h2 class="mt-4">Preguntas: <?= $eval['titulo'] ?></h2>
    <p class="text-muted"><?= $eval['curso'] ?></p>
    
    <div class="row">
        <div class="col-md-5">
            <h4>Agregar Pregunta</h4>
            <form method="POST">
                <div class="mb-3">
                    <label>Pregunta *</label>
                    <textarea name="pregunta" class="form-control" rows="2" required></textarea>
                </div>
                <div class="mb-3">
                    <label>Tipo *</label>
                    <select name="tipo" class="form-control" id="tipo" onchange="toggleOpciones()" required>
                        <option value="multiple">Opción Múltiple</option>
                        <option value="verdadero_falso">Verdadero/Falso</option>
                        <option value="texto">Texto Libre</option>
                    </select>
                </div>
                <div class="mb-3" id="opciones_div">
                    <label>Opciones (separadas por |) *</label>
                    <input type="text" name="opciones" class="form-control" placeholder="Opción A|Opción B|Opción C|Opción D">
                </div>
                <div class="mb-3">
                    <label>Respuesta Correcta *</label>
                    <input type="text" name="respuesta_correcta" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>Puntos *</label>
                    <input type="number" name="puntos" class="form-control" value="10" required>
                </div>
                <button class="btn btn-success">Agregar Pregunta</button>
            </form>
        </div>
        
        <div class="col-md-7">
            <h4>Preguntas Creadas</h4>
            <div class="list-group">
                <?php $num = 1; while($p = $preguntas->fetch_assoc()): ?>
                <div class="list-group-item">
                    <h6><?= $num ?>. <?= $p['pregunta'] ?> <span class="badge bg-primary"><?= $p['puntos'] ?> pts</span></h6>
                    <p class="mb-1"><small><strong>Tipo:</strong> <?= ucfirst($p['tipo']) ?></small></p>
                    <?php if ($p['tipo'] == 'multiple'): ?>
                        <p class="mb-1"><small><strong>Opciones:</strong> <?= $p['opciones'] ?></small></p>
                    <?php endif; ?>
                    <p class="mb-0 text-success"><small>✓ <?= $p['respuesta_correcta'] ?></small></p>
                </div>
                <?php $num++; endwhile; ?>
            </div>
        </div>
    </div>
    
    <a href="ver.php?id=<?= $evaluacion_id ?>" class="btn btn-dark mt-3">Volver a Evaluación</a>
    
    <script>
    function toggleOpciones() {
        const tipo = document.getElementById('tipo').value;
        const div = document.getElementById('opciones_div');
        div.style.display = tipo === 'multiple' ? 'block' : 'none';
    }
    toggleOpciones();
    </script>
</body>
</html>
