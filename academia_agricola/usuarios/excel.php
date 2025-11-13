<?php
session_start();
if (!isset($_SESSION['usuario_id'])) {
    header('Location: ../login.php');
    exit;
}
require_once("../config/db.php");

header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=usuarios_".date('Y-m-d').".xls");

$result = $conn->query("SELECT * FROM usuarios ORDER BY id DESC");
?>
<table border="1">
    <tr>
        <th>ID</th>
        <th>Nombre</th>
        <th>Email</th>
        <th>Teléfono</th>
        <th>Departamento</th>
        <th>Municipio</th>
        <th>Tipo Agricultor</th>
        <th>Fecha Registro</th>
    </tr>
    <?php while($row = $result->fetch_assoc()): ?>
    <tr>
        <td><?= $row['id'] ?></td>
        <td><?= $row['nombre'] ?></td>
        <td><?= $row['email'] ?></td>
        <td><?= $row['telefono'] ?></td>
        <td><?= $row['departamento'] ?></td>
        <td><?= $row['municipio'] ?></td>
        <td><?= $row['tipo_agricultor'] ?></td>
        <td><?= $row['fecha_registro'] ?></td>
    </tr>
    <?php endwhile; ?>
</table>
