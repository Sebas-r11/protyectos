<?php
session_start();
if (!isset($_SESSION['usuario_id'])) {
    header('Location: ../login.php');
    exit;
}
require_once("../config/db.php");

$result = $conn->query("SELECT cert.*, u.nombre, c.titulo, cert.fecha_emision FROM certificados cert JOIN usuarios u ON cert.usuario_id=u.id JOIN cursos c ON cert.curso_id=c.id ORDER BY cert.id DESC");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Certificados</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container">
    <h2 class="mt-4">🎓 Gestión de Certificados</h2>
    
    <table class="table table-striped">
        <tr>
            <th>Código</th>
            <th>Estudiante</th>
            <th>Curso</th>
            <th>Fecha Emisión</th>
            <th>Acciones</th>
        </tr>
        <?php while($row = $result->fetch_assoc()): ?>
        <tr>
            <td><code><?= $row['codigo'] ?></code></td>
            <td><?= $row['nombre'] ?></td>
            <td><?= $row['titulo'] ?></td>
            <td><?= $row['fecha_emision'] ?></td>
            <td>
                <a href="descargar_pdf.php?codigo=<?= $row['codigo'] ?>" class="btn btn-danger btn-sm" target="_blank">Descargar PDF</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
    
    <a href="../index.php" class="btn btn-dark">Volver</a>
    <a href="generar.php" class="btn btn-success">Generar Nuevo</a>
</body>
</html>
