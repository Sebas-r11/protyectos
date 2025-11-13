<?php
session_start();
if (!isset($_SESSION['usuario_id'])) {
    header('Location: ../login.php');
    exit;
}
require_once("../config/db.php");

$curso_id = $_GET['curso_id'] ?? 0;
$where = $curso_id > 0 ? "WHERE curso_id=$curso_id" : "";
$result = $conn->query("SELECT m.*, c.titulo as curso FROM modulos m JOIN cursos c ON m.curso_id=c.id $where ORDER BY m.curso_id, m.orden");

$cursos = $conn->query("SELECT id, titulo FROM cursos ORDER BY titulo");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Módulos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container">
    <h2 class="mt-4">📖 Gestión de Módulos</h2>
    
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
    
    <table class="table table-striped">
        <tr>
            <th>Curso</th>
            <th>Orden</th>
            <th>Título Módulo</th>
            <th>Descripción</th>
            <th>Acciones</th>
        </tr>
        <?php while($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?= $row['curso'] ?></td>
            <td><span class="badge bg-primary"><?= $row['orden'] ?></span></td>
            <td><?= $row['titulo'] ?></td>
            <td><?= substr($row['descripcion'], 0, 80) ?>...</td>
            <td>
                <a href="ver.php?id=<?= $row['id'] ?>" class="btn btn-info btn-sm">Ver</a>
                <a href="editar.php?id=<?= $row['id'] ?>" class="btn btn-primary btn-sm">Editar</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
    
    <a href="../index.php" class="btn btn-dark">Volver</a>
    <a href="crear.php" class="btn btn-success">Nuevo Módulo</a>
</body>
</html>
