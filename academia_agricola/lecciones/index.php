<?php
session_start();
if (!isset($_SESSION['usuario_id'])) {
    header('Location: ../login.php');
    exit;
}
require_once("../config/db.php");

$modulo_id = $_GET['modulo_id'] ?? 0;
$where = $modulo_id > 0 ? "WHERE l.modulo_id=$modulo_id" : "";
$result = $conn->query("SELECT l.*, m.titulo as modulo FROM lecciones l JOIN modulos m ON l.modulo_id=m.id $where ORDER BY l.modulo_id, l.orden");

$modulos = $conn->query("SELECT m.id, m.titulo, c.titulo as curso FROM modulos m JOIN cursos c ON m.curso_id=c.id ORDER BY c.titulo, m.orden");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Lecciones</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container">
    <h2 class="mt-4">📺 Gestión de Lecciones</h2>
    
    <form method="GET" class="mb-3">
        <div class="row">
            <div class="col-md-6">
                <select name="modulo_id" class="form-control">
                    <option value="0">Todos los módulos</option>
                    <?php while($m = $modulos->fetch_assoc()): ?>
                    <option value="<?= $m['id'] ?>" <?= $modulo_id==$m['id'] ? 'selected' : '' ?>><?= $m['curso'] ?> - <?= $m['titulo'] ?></option>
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
            <th>Módulo</th>
            <th>Orden</th>
            <th>Título</th>
            <th>Tipo</th>
            <th>Duración</th>
            <th>Acciones</th>
        </tr>
        <?php while($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?= $row['modulo'] ?></td>
            <td><?= $row['orden'] ?></td>
            <td><?= $row['titulo'] ?></td>
            <td>
                <?php
                $badges = ['video'=>'bg-danger', 'texto'=>'bg-primary', 'audio'=>'bg-warning', 'interactivo'=>'bg-success'];
                ?>
                <span class="badge <?= $badges[$row['tipo']] ?>"><?= ucfirst($row['tipo']) ?></span>
            </td>
            <td><?= $row['duracion'] ?> min</td>
            <td>
                <a href="ver.php?id=<?= $row['id'] ?>" class="btn btn-info btn-sm">Ver</a>
                <a href="editar.php?id=<?= $row['id'] ?>" class="btn btn-primary btn-sm">Editar</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
    
    <a href="../index.php" class="btn btn-dark">Volver</a>
    <a href="crear.php" class="btn btn-success">Nueva Lección</a>
</body>
</html>
