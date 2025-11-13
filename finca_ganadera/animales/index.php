<?php
session_start();
if (!isset($_SESSION['usuario_id'])) {
    header('Location: ../login.php');
    exit;
}
require_once("../config/db.php");

$where = "WHERE activo=1";
if (isset($_GET['buscar']) && $_GET['buscar'] != '') {
    $buscar = $_GET['buscar'];
    $where .= " AND (arete LIKE '%$buscar%' OR especie LIKE '%$buscar%' OR raza LIKE '%$buscar%')";
}
$result = $conn->query("SELECT * FROM animales $where ORDER BY id DESC");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Gestión de Animales</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container">
    <h2 class="mt-4">🐄 Gestión de Animales</h2>
    
    <form method="GET" class="row g-3 mb-3">
        <div class="col-md-8">
            <input type="text" name="buscar" class="form-control" placeholder="Buscar por arete, especie o raza..." value="<?= $_GET['buscar'] ?? '' ?>">
        </div>
        <div class="col-md-4">
            <button class="btn btn-primary">Buscar</button>
            <a href="index.php" class="btn btn-secondary">Limpiar</a>
        </div>
    </form>
    
    <table class="table table-striped">
        <tr>
            <th>Arete</th>
            <th>Especie</th>
            <th>Raza</th>
            <th>Sexo</th>
            <th>Fecha Nac.</th>
            <th>Peso (kg)</th>
            <th>Acciones</th>
        </tr>
        <?php while($row = $result->fetch_assoc()): ?>
        <tr>
            <td><b><?= $row['arete'] ?></b></td>
            <td><?= $row['especie'] ?></td>
            <td><?= $row['raza'] ?></td>
            <td><?= $row['sexo'] ?></td>
            <td><?= date('d/m/Y', strtotime($row['fecha_nacimiento'])) ?></td>
            <td><?= $row['peso_actual'] ?> kg</td>
            <td>
                <a href="ver.php?id=<?= $row['id'] ?>" class="btn btn-info btn-sm">Ver</a>
                <a href="editar.php?id=<?= $row['id'] ?>" class="btn btn-primary btn-sm">Editar</a>
                <a href="desactivar.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm">Desactivar</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
    
    <a href="../index.php" class="btn btn-dark">Volver</a>
    <a href="crear.php" class="btn btn-success">Nuevo Animal</a>
    <a href="excel.php" class="btn btn-success">Exportar Excel</a>
</body>
</html>
