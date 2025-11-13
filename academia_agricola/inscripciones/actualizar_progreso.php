<?php
session_start();
if (!isset($_SESSION['usuario_id'])) {
    header('Location: ../login.php');
    exit;
}
require_once("../config/db.php");

$id = $_GET['id'];
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $progreso = $_POST['progreso'];
    $calificacion = $_POST['calificacion'];
    
    $conn->query("UPDATE inscripciones SET progreso=$progreso, calificacion=$calificacion WHERE id=$id");
    
    // Si completó 100% y tiene calificación >= 70, generar certificado
    if ($progreso == 100 && $calificacion >= 70) {
        $insc = $conn->query("SELECT usuario_id, curso_id FROM inscripciones WHERE id=$id")->fetch_assoc();
        $codigo = strtoupper(substr(md5(time().$insc['usuario_id'].$insc['curso_id']), 0, 10));
        
        $check = $conn->query("SELECT * FROM certificados WHERE usuario_id=".$insc['usuario_id']." AND curso_id=".$insc['curso_id']);
        if ($check->num_rows == 0) {
            $conn->query("INSERT INTO certificados (usuario_id, curso_id, codigo) VALUES (".$insc['usuario_id'].", ".$insc['curso_id'].", '$codigo')");
        }
    }
    
    header("Location: index.php");
    exit;
}

$result = $conn->query("SELECT i.*, u.nombre, c.titulo FROM inscripciones i JOIN usuarios u ON i.usuario_id=u.id JOIN cursos c ON i.curso_id=c.id WHERE i.id=$id");
$row = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Actualizar Progreso</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container">
    <h2 class="mt-4">Actualizar Progreso</h2>
    
    <div class="card mb-3">
        <div class="card-body">
            <h5><?= $row['nombre'] ?> - <?= $row['titulo'] ?></h5>
        </div>
    </div>
    
    <form method="POST" class="col-md-6">
        <div class="mb-3">
            <label>Progreso (%) *</label>
            <input type="number" name="progreso" class="form-control" min="0" max="100" value="<?= $row['progreso'] ?>" required>
        </div>
        <div class="mb-3">
            <label>Calificación (0-100)</label>
            <input type="number" name="calificacion" class="form-control" min="0" max="100" value="<?= $row['calificacion'] ?>">
            <small class="text-muted">Si completa 100% con calificación >= 70, se genera certificado automáticamente</small>
        </div>
        <button class="btn btn-success">Actualizar</button>
        <a href="index.php" class="btn btn-secondary">Cancelar</a>
    </form>
</body>
</html>
