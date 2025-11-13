<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header('Location: ../login.php');
    exit;
}
require_once("../config/db.php");
$result = $conn->query("SELECT * FROM inscripciones ORDER BY id DESC");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Inscripciones</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container">
    <h2 class="mt-4">Listado de Inscripciones</h2>
    <a href="crear.php" class="btn btn-success mb-3">Crear</a>
    <a href="../reportes/inscripciones_pdf.php" class="btn btn-danger mb-3">PDF</a>
    <a href="../reportes/inscripciones_csv.php" class="btn btn-secondary mb-3">CSV</a>
    <a href="../index.php" class="btn btn-dark mb-3">Volver</a>
    <table class="table">
        <tr><th>ID</th><th>Usuario</th><th>Curso</th><th>Acciones</th></tr>
        <?php while($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?= $row['id'] ?></td>
            <td><?= $row['usuario_id'] ?></td>
            <td><?= $row['curso_id'] ?></td>
            <td>
                <a href="ver.php?id=<?= $row['id'] ?>" class="btn btn-info btn-sm">Ver</a>
                <a href="editar.php?id=<?= $row['id'] ?>" class="btn btn-primary btn-sm">Editar</a>
                <a href="eliminar.php?id=<?= $row['id'] ?>" class="btn btn-danger btn-sm">Eliminar</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</body>
</html>
                        <h4 class="card-title">--</h4>
                        <p class="card-text">Realizadas</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card text-bg-info mb-3">
                    <div class="card-header">Inscripciones Pendientes</div>
                    <div class="card-body">
                        <h4 class="card-title">--</h4>
                        <p class="card-text">Por aprobar</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="mb-3">
            <a href="crear.php" class="btn btn-success">Crear inscripción</a>
            <a href="index.php" class="btn btn-info">Ver inscripciones</a>
            <a href="editar.php" class="btn btn-warning">Editar inscripción</a>
            <a href="eliminar.php" class="btn btn-danger">Eliminar inscripción</a>
            <a href="../index.php" class="btn btn-secondary">Volver al dashboard</a>
        </div>
</body>
</html>
