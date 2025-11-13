<?php
session_start();
if (!isset($_SESSION['usuario_id'])) {
    header('Location: ../login.php');
    exit;
}
require_once("../config/db.php");

$where = "WHERE 1=1";
if (isset($_GET['categoria']) && $_GET['categoria'] != '') {
    $where .= " AND categoria='".$_GET['categoria']."'";
}
if (isset($_GET['nivel']) && $_GET['nivel'] != '') {
    $where .= " AND nivel='".$_GET['nivel']."'";
}
$result = $conn->query("SELECT * FROM cursos $where ORDER BY id DESC");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Gestión de Cursos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container">
    <h2 class="mt-4">📚 Gestión de Cursos Agrícolas</h2>
    
    <form method="GET" class="row g-3 mb-3">
        <div class="col-md-4">
            <select name="categoria" class="form-control">
                <option value="">Todas las categorías</option>
                <option value="agricultura" <?= isset($_GET['categoria']) && $_GET['categoria']=='agricultura' ? 'selected' : '' ?>>Agricultura</option>
                <option value="ganadería" <?= isset($_GET['categoria']) && $_GET['categoria']=='ganadería' ? 'selected' : '' ?>>Ganadería</option>
                <option value="riego" <?= isset($_GET['categoria']) && $_GET['categoria']=='riego' ? 'selected' : '' ?>>Riego</option>
                <option value="mercadeo" <?= isset($_GET['categoria']) && $_GET['categoria']=='mercadeo' ? 'selected' : '' ?>>Mercadeo</option>
            </select>
        </div>
        <div class="col-md-4">
            <select name="nivel" class="form-control">
                <option value="">Todos los niveles</option>
                <option value="básico" <?= isset($_GET['nivel']) && $_GET['nivel']=='básico' ? 'selected' : '' ?>>Básico</option>
                <option value="intermedio" <?= isset($_GET['nivel']) && $_GET['nivel']=='intermedio' ? 'selected' : '' ?>>Intermedio</option>
                <option value="avanzado" <?= isset($_GET['nivel']) && $_GET['nivel']=='avanzado' ? 'selected' : '' ?>>Avanzado</option>
            </select>
        </div>
        <div class="col-md-4">
            <button class="btn btn-primary">Filtrar</button>
            <a href="index.php" class="btn btn-secondary">Limpiar</a>
        </div>
    </form>
    
    <div class="row">
        <?php while($row = $result->fetch_assoc()): ?>
        <div class="col-md-6 mb-3">
            <div class="card">
                <div class="card-body">
                    <h5><?= $row['titulo'] ?></h5>
                    <p class="text-muted"><?= substr($row['descripcion'], 0, 100) ?>...</p>
                    <p>
                        <span class="badge bg-primary"><?= ucfirst($row['categoria']) ?></span>
                        <span class="badge bg-secondary"><?= ucfirst($row['nivel']) ?></span>
                        <span class="badge bg-success">$<?= number_format($row['precio']) ?></span>
                    </p>
                    <p><small>👨‍🏫 <?= $row['instructor'] ?> | ⏱️ <?= $row['duracion'] ?> horas</small></p>
                    <a href="ver.php?id=<?= $row['id'] ?>" class="btn btn-info btn-sm">Ver</a>
                    <a href="editar.php?id=<?= $row['id'] ?>" class="btn btn-primary btn-sm">Editar</a>
                </div>
            </div>
        </div>
        <?php endwhile; ?>
    </div>
    
    <a href="../index.php" class="btn btn-dark">Volver</a>
    <a href="crear.php" class="btn btn-success">Nuevo Curso</a>
    <a href="excel.php" class="btn btn-success">Exportar Excel</a>
</body>
</html>
