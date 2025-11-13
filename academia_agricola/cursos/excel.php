<?php
session_start();
if (!isset($_SESSION['usuario_id'])) {
    header('Location: ../login.php');
    exit;
}
require_once("../config/db.php");

header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=cursos_".date('Y-m-d').".xls");

$result = $conn->query("SELECT * FROM cursos ORDER BY id DESC");
?>
<table border="1">
    <tr>
        <th>ID</th>
        <th>Título</th>
        <th>Categoría</th>
        <th>Nivel</th>
        <th>Instructor</th>
        <th>Duración (hrs)</th>
        <th>Precio (COP)</th>
        <th>Fecha Creación</th>
    </tr>
    <?php while($row = $result->fetch_assoc()): ?>
    <tr>
        <td><?= $row['id'] ?></td>
        <td><?= $row['titulo'] ?></td>
        <td><?= $row['categoria'] ?></td>
        <td><?= $row['nivel'] ?></td>
        <td><?= $row['instructor'] ?></td>
        <td><?= $row['duracion'] ?></td>
        <td><?= $row['precio'] ?></td>
        <td><?= $row['fecha_creacion'] ?></td>
    </tr>
    <?php endwhile; ?>
</table>
