<?php
session_start();
if (!isset($_SESSION['usuario_id'])) {
    header('Location: ../login.php');
    exit;
}
require_once("../config/db.php");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $usuario_id = $_POST['usuario_id'];
    $curso_id = $_POST['curso_id'];
    
    // Verificar duplicados
    $check = $conn->query("SELECT * FROM inscripciones WHERE usuario_id=$usuario_id AND curso_id=$curso_id");
    if ($check->num_rows > 0) {
        $error = "El usuario ya está inscrito en este curso";
    } else {
        $conn->query("INSERT INTO inscripciones (usuario_id, curso_id, progreso) VALUES ($usuario_id, $curso_id, 0)");
        header("Location: index.php");
        exit;
    }
}

$usuarios = $conn->query("SELECT id, nombre FROM usuarios ORDER BY nombre");
$cursos = $conn->query("SELECT id, titulo FROM cursos ORDER BY titulo");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Nueva Inscripción</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container">
    <h2 class="mt-4">Inscribir Estudiante a Curso</h2>
    
    <?php if (isset($error)): ?>
    <div class="alert alert-danger"><?= $error ?></div>
    <?php endif; ?>
    
    <form method="POST" class="col-md-6">
        <div class="mb-3">
            <label>Estudiante *</label>
            <select name="usuario_id" class="form-control" required>
                <option value="">Seleccionar...</option>
                <?php while($u = $usuarios->fetch_assoc()): ?>
                <option value="<?= $u['id'] ?>"><?= $u['nombre'] ?></option>
                <?php endwhile; ?>
            </select>
        </div>
        <div class="mb-3">
            <label>Curso *</label>
            <select name="curso_id" class="form-control" required>
                <option value="">Seleccionar...</option>
                <?php while($c = $cursos->fetch_assoc()): ?>
                <option value="<?= $c['id'] ?>"><?= $c['titulo'] ?></option>
                <?php endwhile; ?>
            </select>
        </div>
        <button class="btn btn-success">Inscribir</button>
        <a href="index.php" class="btn btn-secondary">Cancelar</a>
    </form>
</body>
</html>
