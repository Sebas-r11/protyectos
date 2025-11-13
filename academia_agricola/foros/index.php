<?php
session_start();
if (!isset($_SESSION['usuario_id'])) {
    header('Location: ../login.php');
    exit;
}
require_once("../config/db.php");

$curso_id = $_GET['curso_id'] ?? 0;
$where = $curso_id > 0 ? "WHERE f.curso_id=$curso_id" : "";
$result = $conn->query("SELECT f.*, u.nombre, c.titulo as curso FROM foros f JOIN usuarios u ON f.usuario_id=u.id JOIN cursos c ON f.curso_id=c.id $where ORDER BY f.id DESC");

$cursos = $conn->query("SELECT id, titulo FROM cursos ORDER BY titulo");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Foros</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container">
    <h2 class="mt-4">💬 Foros de Discusión</h2>
    
    <form method="GET" class="mb-3">
        <div class="row">
            <div class="col-md-6">
                <select name="curso_id" class="form-control">
                    <option value="0">Todos los cursos</option>
                    <?php while($c = $cursos->fetch_assoc()): ?>
                    <option value="<?= $c['id'] ?>" <?= $curso_id==$c['id'] ? 'selected' : '' ?>><?= $c['titulo'] ?></option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div class="col-md-6">
                <button class="btn btn-primary">Filtrar</button>
                <a href="index.php" class="btn btn-secondary">Limpiar</a>
            </div>
        </div>
    </form>
    
    <div class="list-group">
        <?php while($row = $result->fetch_assoc()): ?>
        <div class="list-group-item">
            <div class="d-flex justify-content-between">
                <h5><?= $row['titulo'] ?></h5>
                <small class="text-muted"><?= $row['fecha_publicacion'] ?></small>
            </div>
            <p class="mb-1"><?= substr($row['mensaje'], 0, 150) ?>...</p>
            <small><strong><?= $row['nombre'] ?></strong> en <span class="badge bg-info"><?= $row['curso'] ?></span></small>
            <div class="mt-2">
                <a href="ver_hilo.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-primary">Ver Completo</a>
            </div>
        </div>
        <?php endwhile; ?>
    </div>
    
    <a href="../index.php" class="btn btn-dark mt-3">Volver</a>
    <a href="crear_hilo.php" class="btn btn-success mt-3">Nuevo Hilo</a>
</body>
</html>
