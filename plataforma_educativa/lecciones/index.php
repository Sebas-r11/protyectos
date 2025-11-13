<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header('Location: ../login.php');
    exit;
}
require_once("../config/db.php");
$sql = "SELECT * FROM lecciones ORDER BY id DESC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Lecciones</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container">
    <h2 class="mt-4">Listado de Lecciones</h2>
    <a href="crear.php" class="btn btn-success mb-3">Crear</a>
    <a href="../reportes/lecciones_pdf.php" class="btn btn-danger mb-3">PDF</a>
    <a href="../reportes/lecciones_csv.php" class="btn btn-secondary mb-3">CSV</a>
    <a href="../index.php" class="btn btn-dark mb-3">Volver</a>
    <table class="table">
        <tr><th>ID</th><th>Título</th><th>Curso</th><th>Acciones</th></tr>
        <?php while($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?= $row['id'] ?></td>
            <td><?= $row['titulo'] ?></td>
            <td><?= $row['curso_id'] ?></td>
            <td>
                <a href="ver.php?id=<?= $row['id'] ?>" class="btn btn-info btn-sm">Ver</a>
                <a href="editar.php?id=<?= $row['id'] ?>" class="btn btn-primary btn-sm">Editar</a>
                <a href="eliminar.php?id=<?= $row['id'] ?>" class="btn btn-danger btn-sm">Eliminar</a>
            </td>
        </tr>
        <?php endwhile; $conn->close(); ?>
    </table>
</body>
</html>
                        <h4 class="card-title">--</h4>
                        <p class="card-text">Publicadas</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card text-bg-info mb-3">
                    <div class="card-header">Lecciones Activas</div>
                    <div class="card-body">
                        <h4 class="card-title">--</h4>
                        <p class="card-text">En curso</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card text-bg-warning mb-3">
                    <div class="card-header">Lecciones Pendientes</div>
                    <div class="card-body">
                        <h4 class="card-title">--</h4>
                        <p class="card-text">Por publicar</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="mb-3">
            <a href="crear.php" class="btn btn-success">Crear lección</a>
            <a href="index.php" class="btn btn-info">Ver lecciones</a>
            <a href="editar.php" class="btn btn-warning">Editar lección</a>
            <a href="eliminar.php" class="btn btn-danger">Eliminar lección</a>
            <a href="../index.php" class="btn btn-secondary">Volver al dashboard</a>
        </div>
</body>
</html>
