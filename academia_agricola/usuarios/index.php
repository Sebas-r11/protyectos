<?php
session_start();
if (!isset($_SESSION['usuario_id'])) {
    header('Location: ../login.php');
    exit;
}
require_once("../config/db.php");

$where = "WHERE 1=1";
if (isset($_GET['tipo']) && $_GET['tipo'] != '') {
    $where .= " AND tipo_agricultor='".$_GET['tipo']."'";
}
if (isset($_GET['depto']) && $_GET['depto'] != '') {
    $where .= " AND departamento LIKE '%".$_GET['depto']."%'";
}
$result = $conn->query("SELECT * FROM usuarios $where ORDER BY id DESC");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Gestión de Usuarios</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container">
    <h2 class="mt-4">👥 Gestión de Usuarios (Agricultores)</h2>
    
    <form method="GET" class="row g-3 mb-3">
        <div class="col-md-4">
            <select name="tipo" class="form-control">
                <option value="">Todos los tipos</option>
                <option value="pequeño" <?= isset($_GET['tipo']) && $_GET['tipo']=='pequeño' ? 'selected' : '' ?>>Pequeño</option>
                <option value="mediano" <?= isset($_GET['tipo']) && $_GET['tipo']=='mediano' ? 'selected' : '' ?>>Mediano</option>
                <option value="grande" <?= isset($_GET['tipo']) && $_GET['tipo']=='grande' ? 'selected' : '' ?>>Grande</option>
            </select>
        </div>
        <div class="col-md-4">
            <input type="text" name="depto" class="form-control" placeholder="Departamento" value="<?= $_GET['depto'] ?? '' ?>">
        </div>
        <div class="col-md-4">
            <button class="btn btn-primary">Filtrar</button>
            <a href="index.php" class="btn btn-secondary">Limpiar</a>
        </div>
    </form>
    
    <table class="table table-striped">
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Email</th>
            <th>Teléfono</th>
            <th>Departamento</th>
            <th>Municipio</th>
            <th>Tipo</th>
            <th>Acciones</th>
        </tr>
        <?php while($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?= $row['id'] ?></td>
            <td><?= $row['nombre'] ?></td>
            <td><?= $row['email'] ?></td>
            <td><?= $row['telefono'] ?></td>
            <td><?= $row['departamento'] ?></td>
            <td><?= $row['municipio'] ?></td>
            <td><span class="badge bg-info"><?= ucfirst($row['tipo_agricultor']) ?></span></td>
            <td>
                <a href="ver.php?id=<?= $row['id'] ?>" class="btn btn-info btn-sm">Ver</a>
                <a href="editar.php?id=<?= $row['id'] ?>" class="btn btn-primary btn-sm">Editar</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
    
    <a href="../index.php" class="btn btn-dark">Volver</a>
    <a href="crear.php" class="btn btn-success">Nuevo Usuario</a>
    <a href="excel.php" class="btn btn-success">Exportar Excel</a>
</body>
</html>
