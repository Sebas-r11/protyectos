<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header('Location: ../login.php');
    exit;
}
require_once("../config/db.php");
$sql = "SELECT * FROM cursos ORDER BY id DESC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Cursos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container">
    <h2 class="mt-4">Listado de Cursos</h2>
    <a href="crear.php" class="btn btn-success mb-3">Crear</a>
    <a href="../reportes/cursos_pdf.php" class="btn btn-danger mb-3">PDF</a>
    <a href="../reportes/cursos_csv.php" class="btn btn-secondary mb-3">CSV</a>
    <a href="../index.php" class="btn btn-dark mb-3">Volver</a>
    <table class="table">
        <tr><th>ID</th><th>Nombre</th><th>Descripción</th><th>Acciones</th></tr>
        <?php while($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?= $row['id'] ?></td>
            <td><?= $row['nombre'] ?></td>
            <td><?= $row['descripcion'] ?></td>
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
